<?php

declare(strict_types=1);

namespace Tald\Directory\Rest;

use Tald\Directory\Core\Settings;
use Tald\Directory\PostTypes\LeadPostType;

final class IntakeController
{
    public const NAMESPACE = 'tald/v1';

    public function init(): void
    {
        add_action('rest_api_init', [$this, 'registerRoutes']);
    }

    public function registerRoutes(): void
    {
        register_rest_route(self::NAMESPACE, '/intake', [
            'methods'             => \WP_REST_Server::CREATABLE,
            'callback'            => [$this, 'handleSubmit'],
            'permission_callback' => '__return_true',
        ]);
    }

    public function handleSubmit(\WP_REST_Request $request): \WP_REST_Response
    {
        // Honeypot check (silent success for bots)
        $honeypot = trim((string) $request->get_param('company_website'));
        if ($honeypot !== '') {
            return new \WP_REST_Response([
                'ok'      => true,
                'ref'     => 'TALD-RECEIVED',
                'message' => 'Request received.',
            ], 200);
        }

        // Rate limiting per IP (max 6 submissions per 15 min)
        $ip      = $this->clientIp();
        $rlKey   = 'tald_rl_' . md5($ip);
        $hits    = (int) get_transient($rlKey);
        if ($hits >= 6) {
            return new \WP_REST_Response([
                'ok'    => false,
                'error' => 'Too many requests in a short time. Please wait a few minutes and try again.',
            ], 429);
        }
        set_transient($rlKey, $hits + 1, 15 * MINUTE_IN_SECONDS);

        $name         = sanitize_text_field((string) $request->get_param('name'));
        $phoneRaw     = sanitize_text_field((string) $request->get_param('phone'));
        $description  = sanitize_textarea_field((string) $request->get_param('description'));
        $email        = sanitize_email((string) $request->get_param('email'));
        $crashLoc     = sanitize_text_field((string) $request->get_param('crash_location'));
        $jurisdiction = sanitize_text_field((string) $request->get_param('jurisdiction'));
        $attorney     = sanitize_text_field((string) $request->get_param('attorney'));
        $attorneyId   = absint($request->get_param('attorney_id'));
        $inquiryType  = sanitize_key((string) ($request->get_param('inquiry_type') ?: 'case_review'));
        $firmName     = sanitize_text_field((string) $request->get_param('firm_name'));
        $website      = esc_url_raw((string) $request->get_param('website'));
        $rating       = max(0, min(5, absint($request->get_param('rating'))));
        $sourceUrl    = esc_url_raw((string) $request->get_param('source_url'));

        $isFirmClaim     = ($inquiryType === 'firm_claim');
        $isAttorneyRev   = ($inquiryType === 'attorney_review');
        $digits          = preg_replace('/\D+/', '', $phoneRaw) ?: '';

        if ($isAttorneyRev) {
            if (mb_strlen($attorney) < 2) {
                return new \WP_REST_Response([
                    'ok'    => false,
                    'field' => 'attorney',
                    'error' => 'Please enter the lawyer or law firm name.',
                ], 422);
            }
            if (mb_strlen($jurisdiction) < 2) {
                return new \WP_REST_Response([
                    'ok'    => false,
                    'field' => 'jurisdiction',
                    'error' => 'Please enter the lawyer’s city and state/province.',
                ], 422);
            }
            if ($rating < 1 || $rating > 5) {
                return new \WP_REST_Response([
                    'ok'    => false,
                    'field' => 'rating',
                    'error' => 'Please select a star rating from 1 to 5.',
                ], 422);
            }
            if (mb_strlen($description) < 15) {
                return new \WP_REST_Response([
                    'ok'    => false,
                    'field' => 'description',
                    'error' => 'Please share at least a brief sentence about your experience.',
                ], 422);
            }
            if ($name === '') {
                $name = 'Anonymous Reviewer';
            }
        } else {
            if (mb_strlen($name) < 2) {
                return new \WP_REST_Response([
                    'ok'    => false,
                    'field' => 'name',
                    'error' => 'Please enter your full name (at least 2 characters).',
                ], 422);
            }

            if ($isFirmClaim) {
                if ($email === '') {
                    return new \WP_REST_Response([
                        'ok'    => false,
                        'field' => 'email',
                        'error' => 'Please enter a valid law firm email address.',
                    ], 422);
                }
            } elseif (strlen($digits) < 10 || strlen($digits) > 15) {
                return new \WP_REST_Response([
                    'ok'    => false,
                    'field' => 'phone',
                    'error' => 'Enter a valid 10-digit US or Canadian phone number.',
                ], 422);
            }
        }

        $refPrefix    = $isAttorneyRev ? 'TALD-REV-' : ($isFirmClaim ? 'TALD-FIRM-' : 'TALD-');
        $refCode      = $refPrefix . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $effectiveLoc = $crashLoc ?: ($jurisdiction ?: 'Not specified');
        $isAfterHours = self::isAfterHoursNow();

        // Check whether the selected attorney has a direct verified intake email configured.
        $directFirmEmail = '';
        if (!$isFirmClaim && !$isAttorneyRev && $attorneyId > 0) {
            $attPost = get_post($attorneyId);
            if ($attPost instanceof \WP_Post && $attPost->post_type === 'tald_attorney' && $attPost->post_status === 'publish') {
                $candidate = sanitize_email((string) get_post_meta($attorneyId, '_tald_intake_email', true));
                if ($candidate !== '') {
                    $directFirmEmail = $candidate;
                }
            }
        }

        $bodyLines = $isAttorneyRev
            ? [
                "Reference: {$refCode}",
                'Inquiry Type: Attorney Client Review (Moderation Queue)',
                "Reviewed Lawyer / Firm: {$attorney}",
                "Lawyer City / State: {$effectiveLoc}",
                'Lawyer Website: ' . ($website ?: 'Not provided'),
                "Star Rating: {$rating} / 5",
                "Reviewer Name: {$name}",
                'Reviewer Email: ' . ($email ?: 'Anonymous / Not provided'),
                'Review Details:',
                $description,
                '',
                'Source Page: ' . ($sourceUrl ?: home_url('/truck-accident-lawyers-reviews/')),
                'Submitted UTC: ' . gmdate('Y-m-d H:i:s') . ' UTC',
            ]
            : ($isFirmClaim
            ? [
                "Reference: {$refCode}",
                'Inquiry Type: Law Firm Profile Verification / Partnership',
                "Contact Name: {$name}",
                'Law Firm: ' . ($firmName ?: 'Not specified'),
                "Email: {$email}",
                'Phone: ' . ($phoneRaw ?: 'Not provided'),
                "City / Corridor: {$effectiveLoc}",
                'Notes / Requested Updates:',
                $description ?: '(No note entered)',
                '',
                'Source Page: ' . ($sourceUrl ?: home_url('/for-law-firms/')),
                'Submitted UTC: ' . gmdate('Y-m-d H:i:s') . ' UTC',
            ]
            : [
                "Reference: {$refCode}",
                "Full Name: {$name}",
                "Phone: {$phoneRaw}",
                'Email: ' . ($email ?: 'Not provided'),
                "Jurisdiction / Crash Location: {$effectiveLoc}",
                'Selected Counsel: ' . ($attorney ?: 'Best verified match'),
                'Direct Firm Routing: ' . ($directFirmEmail ?: 'Central TALD review'),
                'After-Hours Submission: ' . ($isAfterHours ? 'Yes (Priority Morning Follow-Up)' : 'No (Business Hours)'),
                'Brief Note:',
                $description ?: '(No note entered)',
                '',
                'Source Page: ' . ($sourceUrl ?: home_url('/')),
                'Submitted UTC: ' . gmdate('Y-m-d H:i:s') . ' UTC',
            ]);
        $plainBody = implode("\n", $bodyLines);

        // 1. Always log to private WP Lead CPT first so zero leads can ever be lost
        $leadId = wp_insert_post([
            'post_type'    => LeadPostType::POST_TYPE,
            'post_status'  => 'private',
            'post_title'   => $isAttorneyRev
                ? "{$refCode} — [Review {$rating}/5] {$attorney}"
                : ($isFirmClaim
                    ? "{$refCode} — [Firm] " . ($firmName ?: $name)
                    : "{$refCode} — {$name}"),
            'post_content' => $plainBody,
        ], true);

        if (!is_wp_error($leadId)) {
            update_post_meta($leadId, '_tald_lead_ref', $refCode);
            update_post_meta($leadId, '_tald_lead_type', $inquiryType);
            update_post_meta($leadId, '_tald_lead_name', $name);
            update_post_meta($leadId, '_tald_lead_phone', $phoneRaw);
            update_post_meta($leadId, '_tald_lead_email', $email);
            update_post_meta($leadId, '_tald_lead_location', $effectiveLoc);
            update_post_meta($leadId, '_tald_lead_attorney', $attorney ?: $firmName);
            update_post_meta($leadId, '_tald_lead_attorney_id', $attorneyId);
            if ($isAttorneyRev) {
                update_post_meta($leadId, '_tald_lead_rating', $rating);
                update_post_meta($leadId, '_tald_lead_website', $website);
            }
            update_post_meta($leadId, '_tald_lead_routed_to', $directFirmEmail ?: 'central');
            update_post_meta($leadId, '_tald_lead_source_url', $sourceUrl);
        }

        // 2. Send email notification to configured operator (plus direct firm intake if verified)
        $recipient = (string) Settings::get('lead_recipient_email', 'maharaja030@gmail.com');
        $cc        = (string) Settings::get('lead_cc_email', '');
        $subject   = $isAttorneyRev
            ? "[TALD Attorney Review {$refCode}] {$attorney} ({$rating}/5) — {$effectiveLoc}"
            : ($isFirmClaim
                ? "[TALD Firm Verification {$refCode}] " . ($firmName ?: $name) . " — {$effectiveLoc}"
                : "[TALD Case Review {$refCode}] {$name} — {$effectiveLoc}");
        $host      = wp_parse_url(home_url(), PHP_URL_HOST) ?: 'truckaccidentlawyersdir.com';
        $host      = preg_replace('/^www\./i', '', (string) $host) ?: 'truckaccidentlawyersdir.com';
        $brandName = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        $headers   = [
            'Content-Type: text/plain; charset=UTF-8',
            "From: {$brandName} <intake@{$host}>",
        ];
        if ($email !== '') {
            $headers[] = "Reply-To: {$name} <{$email}>";
        }
        if ($cc !== '') {
            $headers[] = "Cc: {$cc}";
        }

        $mailSent = wp_mail($recipient, $subject, $plainBody, $headers);
        $routedNote = $mailSent ? "Sent to {$recipient}" : 'Logged in WP (check SMTP)';

        // 2b. Direct firm routing when selected counsel has a verified _tald_intake_email
        if ($directFirmEmail !== '' && strcasecmp($directFirmEmail, $recipient) !== 0) {
            $firmHeaders = [
                'Content-Type: text/plain; charset=UTF-8',
                "From: {$brandName} <intake@{$host}>",
            ];
            if ($email !== '') {
                $firmHeaders[] = "Reply-To: {$name} <{$email}>";
            }
            $firmSubject = "[Direct TALD Directory Inquiry {$refCode}] {$effectiveLoc}";
            $firmSent    = wp_mail($directFirmEmail, $firmSubject, $plainBody, $firmHeaders);
            $routedNote .= $firmSent ? " + Direct to {$directFirmEmail}" : " (Direct {$directFirmEmail} failed)";
        }

        // 2c. Instant visitor confirmation email + 72-Hour Preservation Checklist (when email is supplied)
        if ($email !== '') {
            $ackHeaders = [
                'Content-Type: text/plain; charset=UTF-8',
                "From: {$brandName} <intake@{$host}>",
            ];
            if ($isAttorneyRev) {
                $ackSubject = "We received your attorney review ({$refCode})";
                $ackBody    = implode("\n", [
                    'Hi' . ($name !== 'Anonymous Reviewer' ? " {$name}" : '') . ',',
                    '',
                    "Thank you for submitting your experience regarding {$attorney} ({$rating}/5 stars).",
                    "Reference: {$refCode}",
                    '',
                    'Your email address will never be published. Our editorial team moderates submissions for authenticity.',
                    '',
                    "— {$brandName}",
                    home_url('/'),
                ]);
            } elseif ($isFirmClaim) {
                $ackSubject = "We received your TALD listing inquiry ({$refCode})";
                $ackBody    = implode("\n", [
                    "Hi {$name},",
                    '',
                    "Thank you for reaching out to {$brandName} regarding " . ($firmName ?: 'your firm profile') . '.',
                    "Reference: {$refCode}",
                    '',
                    'Our editorial team will review your updates and follow up by email within 1 business day.',
                    '',
                    "— {$brandName}",
                    home_url('/'),
                ]);
            } else {
                $ackSubject = "Your confidential TALD case review request ({$refCode})";
                $ackBody    = implode("\n", [
                    "Hi {$name},",
                    '',
                    "We received your confidential truck accident case review request (Reference: {$refCode}).",
                    "Corridor / Location: {$effectiveLoc}",
                    'Selected Counsel: ' . ($attorney ?: 'Verified local trucking counsel'),
                    'Expected Follow-Up: ' . ($isAfterHours
                        ? 'Logged after hours — prioritized for follow-up within 24 hours.'
                        : 'Routed for prompt follow-up (typically within 24 hours).'),
                    '',
                    'WHILE YOU WAIT — FIRST 72 HOURS EVIDENCE CHECKLIST:',
                    '1. Do not give a recorded statement to the trucking carrier’s insurance adjuster before speaking with counsel.',
                    '2. Save photos of the cab door (USDOT number), license plates, crash scene, and police report slip.',
                    '3. Seek medical evaluation promptly — neck, back, and head injuries often appear hours or days later.',
                    '4. Ask counsel about issuing a preservation (spoliation) letter for ECM black-box data, ELD driver logs, and dashcam video before routine overwrite cycles.',
                    '',
                    'Directory Disclosure: Truck Accident Lawyers Directory is an independent legal directory, not a law firm. Submitting this request does not create an attorney-client relationship.',
                    '',
                    "— {$brandName}",
                    home_url('/'),
                ]);
            }
            wp_mail($email, $ackSubject, $ackBody, $ackHeaders);
        }

        if (!is_wp_error($leadId)) {
            update_post_meta($leadId, '_tald_lead_mail_status', $routedNote);
        }

        // 3. Optional Google Sheets / Zapier Webhook mirror (non-blocking)
        $webhook = (string) Settings::get('google_sheets_webhook', '');
        if ($webhook !== '') {
            wp_remote_post($webhook, [
                'timeout'  => 5,
                'blocking' => false,
                'headers'  => ['Content-Type' => 'application/json'],
                'body'     => wp_json_encode([
                    'ref'          => $refCode,
                    'name'         => $name,
                    'phone'        => $phoneRaw,
                    'email'        => $email,
                    'jurisdiction' => $effectiveLoc,
                    'attorney'     => $attorney,
                    'description'  => $description,
                    'source_url'   => $sourceUrl,
                    'after_hours'  => $isAfterHours,
                    'submitted_at' => gmdate('c'),
                ]),
            ]);
        }

        $redirectPath = trim((string) Settings::get('redirect_after_submit', ''));
        $redirectUrl  = $redirectPath !== '' ? home_url($redirectPath) : '';

        return new \WP_REST_Response([
            'ok'             => true,
            'ref'            => $refCode,
            'is_after_hours' => $isAfterHours,
            'redirect_url'   => $redirectUrl,
            'gtm_event'      => (string) Settings::get('gtm_event_name', 'tald_case_review_submit'),
            'message'        => $isAfterHours
                ? 'Your request is logged for priority morning follow-up.'
                : 'Your confidential case review request has been received.',
        ], 200);
    }

    public static function isAfterHoursNow(): bool
    {
        $tzName = (string) Settings::get('business_timezone', 'America/Chicago');
        $start  = (int) Settings::get('business_start_hour', 8);
        $end    = (int) Settings::get('business_end_hour', 18);
        try {
            $now  = new \DateTimeImmutable('now', new \DateTimeZone($tzName));
            $hour = (int) $now->format('G');
            $dow  = (int) $now->format('N'); // 1=Mon..7=Sun
            return $dow >= 6 || $hour < $start || $hour >= $end;
        } catch (\Throwable) {
            return false;
        }
    }

    private function clientIp(): string
    {
        $remote = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return is_string($remote) ? $remote : '0.0.0.0';
    }
}
