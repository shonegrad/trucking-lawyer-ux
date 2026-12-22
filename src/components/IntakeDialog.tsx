import { useEffect, useId, useRef, useState } from 'react';
import { AlertCircle, CheckCircle2, Clock, Shield, X } from 'lucide-react';
import { Attorney, CorridorLocation } from '../data/directory';
import { NativeDialog } from './NativeDialog';

export type IntakePreset = 'fresh' | 'prefilled' | 'missing-phone';

interface IntakeDialogProps {
  open: boolean;
  onClose: () => void;
  selectedAttorney: Attorney | null;
  selectedLocation: CorridorLocation | null;
  isAfterHours: boolean;
  preset: IntakePreset;
  onClearAttorney: () => void;
  onClearLocation: () => void;
}

const INCIDENT_PROMPTS = [
  'Highway collision with semi-truck',
  'Rear-ended by commercial tractor-trailer',
  'Cross-border carrier / out-of-province truck',
  'Injuries / hospital visit',
];

function isValidPhone(raw: string): boolean {
  const digits = raw.replace(/\D/g, '');
  return digits.length >= 10 && digits.length <= 15;
}

export function IntakeDialog({
  open,
  onClose,
  selectedAttorney,
  selectedLocation,
  isAfterHours,
  preset,
  onClearAttorney,
  onClearLocation,
}: IntakeDialogProps) {
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [description, setDescription] = useState('');
  const [email, setEmail] = useState('');
  const [crashLocation, setCrashLocation] = useState('');

  const [touchedName, setTouchedName] = useState(false);
  const [touchedPhone, setTouchedPhone] = useState(false);
  const [submitAttempted, setSubmitAttempted] = useState(false);
  const [submittedRef, setSubmittedRef] = useState<string | null>(null);
  const [liveAnnouncement, setLiveAnnouncement] = useState('');

  const nameRef = useRef<HTMLInputElement>(null);
  const phoneRef = useRef<HTMLInputElement>(null);

  const nameId = useId();
  const nameHintId = useId();
  const nameErrorId = useId();
  const phoneId = useId();
  const phoneHintId = useId();
  const phoneErrorId = useId();
  const descId = useId();
  const descHintId = useId();
  const emailId = useId();
  const crashLocId = useId();

  useEffect(() => {
    if (!open) return;
    setSubmittedRef(null);
    setLiveAnnouncement('');

    if (preset === 'prefilled') {
      setName('Jordan Alvarez');
      setPhone('(416) 555-0192');
      setDescription('Highway 401 lane-change collision with an 18-wheeler near Mississauga.');
      setTouchedName(false);
      setTouchedPhone(false);
      setSubmitAttempted(false);
    } else if (preset === 'missing-phone') {
      setName('Jordan Alvarez');
      setPhone('');
      setDescription('Rear-ended by a commercial semi on I-35. Treated at ER.');
      setTouchedName(false);
      setTouchedPhone(true);
      setSubmitAttempted(true);
      setLiveAnnouncement('Phone number: Enter a valid 10-digit North American phone number so counsel can call you back.');
    } else {
      setName('');
      setPhone('');
      setDescription('');
      setEmail('');
      setCrashLocation('');
      setTouchedName(false);
      setTouchedPhone(false);
      setSubmitAttempted(false);
    }
  }, [open, preset]);

  const nameInvalid = (touchedName || submitAttempted) && name.trim().length < 2;
  const phoneInvalid = (touchedPhone || submitAttempted) && !isValidPhone(phone);

  const appendPrompt = (snippet: string) => {
    setDescription((prev) => {
      if (prev.toLowerCase().includes(snippet.toLowerCase())) return prev;
      return prev.trim() ? `${prev.trim()} · ${snippet}` : snippet;
    });
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setSubmitAttempted(true);
    setTouchedName(true);
    setTouchedPhone(true);

    const badName = name.trim().length < 2;
    const badPhone = !isValidPhone(phone);

    if (badName) {
      nameRef.current?.focus();
      setLiveAnnouncement('Full name: Please enter your name.');
      return;
    }
    if (badPhone) {
      phoneRef.current?.focus();
      setLiveAnnouncement(
        'Phone number: Enter a valid 10-digit US or Canadian phone number.'
      );
      return;
    }

    const refCode = `TL-${Math.floor(100000 + Math.random() * 900000)}`;
    setSubmittedRef(refCode);
    setLiveAnnouncement(
      `Case review request received. Reference number ${refCode}.`
    );
  };

  const activeLocationLabel =
    selectedLocation?.label ||
    (selectedAttorney ? `${selectedAttorney.city}, ${selectedAttorney.region}` : null);

  const pinnedContextChips =
    !submittedRef && (selectedAttorney || activeLocationLabel) ? (
      <div className="context-chips" style={{ marginBottom: 0 }} aria-label="Carried-over context">
        {selectedAttorney && (
          <span className="context-chip">
            Counsel: {selectedAttorney.name}
            <button
              type="button"
              onClick={onClearAttorney}
              aria-label={`Remove selected counsel ${selectedAttorney.name}`}
            >
              <X size={14} aria-hidden="true" />
            </button>
          </span>
        )}
        {activeLocationLabel && (
          <span className="context-chip">
            Jurisdiction: {activeLocationLabel}
            {selectedLocation && (
              <button
                type="button"
                onClick={onClearLocation}
                aria-label={`Remove selected location ${activeLocationLabel}`}
              >
                <X size={14} aria-hidden="true" />
              </button>
            )}
          </span>
        )}
      </div>
    ) : null;

  return (
    <NativeDialog
      open={open}
      onClose={onClose}
      title={submittedRef ? 'Case review request received' : 'Request a free case review'}
      subtitle={
        submittedRef
          ? `Reference ${submittedRef} · Confidential & zero obligation`
          : '3 quick fields — your selected corridor and counsel carry over automatically.'
      }
      pinnedTop={pinnedContextChips}
    >
      {/* Single polite live region for screen-reader error & status updates */}
      <div aria-live="polite" className="visually-hidden">
        {liveAnnouncement}
      </div>

      {submittedRef ? (
        <div className="success-panel">
          <div className={`success-banner${isAfterHours ? ' success-banner--after' : ''}`}>
            {isAfterHours ? (
              <Clock size={22} aria-hidden="true" style={{ flexShrink: 0, marginTop: 2 }} />
            ) : (
              <CheckCircle2 size={22} aria-hidden="true" style={{ flexShrink: 0, marginTop: 2 }} />
            )}
            <div>
              <strong>
                {isAfterHours
                  ? 'Queued for first-priority 8:00 AM callback'
                  : `Routed directly — expected callback in ~${selectedAttorney?.responseMinutes ?? 3} minutes`}
              </strong>
              <p style={{ margin: '4px 0 0', fontSize: '0.88rem' }}>
                {selectedAttorney
                  ? `Sent to ${selectedAttorney.name} (${selectedAttorney.firm}) for ${name.trim()} at ${phone}.`
                  : `Matched to verified trucking counsel${activeLocationLabel ? ` near ${activeLocationLabel}` : ''} for ${name.trim()} at ${phone}.`}
              </p>
            </div>
          </div>

          <div
            style={{
              background: 'var(--bg-canvas)',
              border: '1px solid var(--border-subtle)',
              borderRadius: 'var(--radius-md)',
              padding: 16,
              fontSize: '0.88rem',
            }}
          >
            <strong style={{ display: 'block', marginBottom: 8 }}>
              While you wait — 3 steps that protect your claim
            </strong>
            <ul style={{ margin: 0, paddingLeft: 18, display: 'grid', gap: 6, color: 'var(--ink-secondary)' }}>
              <li>Do not give a recorded statement to the trucking carrier’s insurance adjuster yet.</li>
              <li>Keep photos of the cab door (USDOT / CVOR number), license plates, and crash report slip.</li>
              <li>Note any delayed symptoms (neck, back, headaches, or dizziness) for your doctor.</li>
            </ul>
          </div>

          <div style={{ display: 'flex', gap: 10, justifyContent: 'flex-end' }}>
            <button type="button" className="btn btn--primary" onClick={onClose}>
              Return to directory
            </button>
          </div>
        </div>
      ) : (
        <form onSubmit={handleSubmit} noValidate className="form-stack">
          {isAfterHours && (
            <div
              className="success-banner success-banner--after"
              style={{ padding: '10px 14px', fontSize: '0.84rem' }}
            >
              <Clock size={18} aria-hidden="true" style={{ flexShrink: 0, marginTop: 2 }} />
              <span>
                <strong>After hours right now:</strong> Phone lines reopen at 8:00 AM local time.
                Submitting here locks in first-morning priority and starts evidence preservation guidance immediately.
              </span>
            </div>
          )}

          {/* Field 1: Name */}
          <div className="field">
            <label htmlFor={nameId}>Full name</label>
            <span id={nameHintId} className="field-hint">
              So counsel knows who to ask for when calling back.
            </span>
            <input
              ref={nameRef}
              id={nameId}
              name="name"
              type="text"
              required
              minLength={2}
              autoComplete="name"
              autoFocus={preset !== 'missing-phone'}
              value={name}
              className={nameInvalid ? 'is-invalid' : undefined}
              aria-invalid={nameInvalid ? 'true' : 'false'}
              aria-describedby={nameInvalid ? `${nameHintId} ${nameErrorId}` : nameHintId}
              onChange={(e) => setName(e.target.value)}
              onBlur={() => setTouchedName(true)}
            />
            {nameInvalid && (
              <div id={nameErrorId} className="field-error">
                <AlertCircle size={16} role="img" aria-label="Error" style={{ flexShrink: 0, marginTop: 2 }} />
                <span>Please enter your full name (at least 2 characters).</span>
              </div>
            )}
          </div>

          {/* Field 2: Phone */}
          <div className="field">
            <label htmlFor={phoneId}>Phone number</label>
            <span id={phoneHintId} className="field-hint">
              {isAfterHours
                ? '10-digit US or Canadian number — priority callback at 8:00 AM local time.'
                : '10-digit US or Canadian number — typical callback in ~3 minutes.'}
            </span>
            <input
              ref={phoneRef}
              id={phoneId}
              name="tel"
              type="tel"
              inputMode="tel"
              required
              autoComplete="tel"
              autoFocus={preset === 'missing-phone'}
              placeholder="(416) 555-0192 or (512) 555-0140"
              value={phone}
              className={phoneInvalid ? 'is-invalid' : undefined}
              aria-invalid={phoneInvalid ? 'true' : 'false'}
              aria-describedby={phoneInvalid ? `${phoneHintId} ${phoneErrorId}` : phoneHintId}
              onChange={(e) => setPhone(e.target.value)}
              onBlur={() => {
                setTouchedPhone(true);
                if (!isValidPhone(phone)) {
                  setLiveAnnouncement(
                    'Phone number: Enter a valid 10-digit US or Canadian phone number.'
                  );
                }
              }}
            />
            {phoneInvalid && (
              <div id={phoneErrorId} className="field-error">
                <AlertCircle size={16} role="img" aria-label="Error" style={{ flexShrink: 0, marginTop: 2 }} />
                <span>
                  Enter a valid 10-digit phone number (e.g., 416-555-0192 or 512-555-0140).
                </span>
              </div>
            )}
          </div>

          {/* Field 3: Brief Description (optional with 1-tap chips) */}
          <div className="field">
            <label htmlFor={descId}>Brief note on what happened (optional)</label>
            <span id={descHintId} className="field-hint">
              A sentence or tap a quick tag below — you can share full details on the call.
            </span>
            <textarea
              id={descId}
              name="description"
              rows={3}
              aria-describedby={descHintId}
              placeholder="e.g., Rear-ended by a semi-truck on Highway 401 yesterday evening"
              value={description}
              onChange={(e) => setDescription(e.target.value)}
            />
            <div className="quick-tags" aria-label="Quick incident phrases">
              {INCIDENT_PROMPTS.map((snippet) => (
                <button
                  key={snippet}
                  type="button"
                  className="quick-tag-btn"
                  onClick={() => appendPrompt(snippet)}
                >
                  + {snippet}
                </button>
              ))}
            </div>
          </div>

          {/* Progressive disclosure for optional email / alternate crash location */}
          <details className="optional-details">
            <summary>Optional: Add email or different crash location</summary>
            <div className="form-stack" style={{ marginTop: 12 }}>
              <div className="field">
                <label htmlFor={emailId}>Email address (optional)</label>
                <input
                  id={emailId}
                  type="email"
                  autoComplete="email"
                  placeholder="you@example.com"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />
              </div>
              <div className="field">
                <label htmlFor={crashLocId}>Highway or city of crash (optional)</label>
                <input
                  id={crashLocId}
                  type="text"
                  placeholder="e.g., I-35 near Round Rock, TX"
                  value={crashLocation}
                  onChange={(e) => setCrashLocation(e.target.value)}
                />
              </div>
            </div>
          </details>

          <div
            style={{
              display: 'flex',
              alignItems: 'center',
              gap: 8,
              fontSize: '0.8rem',
              color: 'var(--ink-muted)',
            }}
          >
            <Shield size={15} aria-hidden="true" style={{ flexShrink: 0, color: 'var(--accent-primary)' }} />
            <span>
              Confidential routing. Submitting does not create an attorney-client relationship.
            </span>
          </div>

          <div style={{ display: 'flex', gap: 10, justifyContent: 'flex-end', marginTop: 4 }}>
            <button type="button" className="btn btn--secondary" onClick={onClose}>
              Cancel
            </button>
            <button type="submit" className="btn btn--primary">
              {isAfterHours ? 'Queue 8:00 AM callback' : 'Send review request'}
            </button>
          </div>
        </form>
      )}
    </NativeDialog>
  );
}
