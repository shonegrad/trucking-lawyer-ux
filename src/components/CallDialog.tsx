import { Clock, PhoneCall, ShieldCheck } from 'lucide-react';
import { Attorney } from '../data/directory';
import { NativeDialog } from './NativeDialog';

interface CallDialogProps {
  open: boolean;
  onClose: () => void;
  isAfterHours: boolean;
  selectedAttorney: Attorney | null;
  onSwitchToIntake: () => void;
}

export function CallDialog({
  open,
  onClose,
  isAfterHours,
  selectedAttorney,
  onSwitchToIntake,
}: CallDialogProps) {
  const number = selectedAttorney?.directLine ?? '+1 (888) 555-0199';
  const targetLabel = selectedAttorney
    ? `${selectedAttorney.name} (${selectedAttorney.firm})`
    : 'North American Trucking Intake Desk';

  if (isAfterHours) {
    return (
      <NativeDialog
        open={open}
        onClose={onClose}
        narrow
        title="Phone lines are closed after hours"
        subtitle="Honest routing — no dead rings or outsourced call-center scripts."
      >
        <div style={{ display: 'grid', gap: 16 }}>
          <div
            className="success-banner success-banner--after"
            style={{ fontSize: '0.88rem' }}
          >
            <Clock size={20} aria-hidden="true" style={{ flexShrink: 0, marginTop: 2 }} />
            <div>
              <strong>Simulated local time: 2:10 AM</strong>
              <p style={{ margin: '4px 0 0' }}>
                Direct intake lines for {targetLabel} reopen at <strong>8:00 AM</strong>.
                Submitting the 3-field request queues you first in line for morning review.
              </p>
            </div>
          </div>

          <div
            style={{
              background: 'var(--bg-canvas)',
              border: '1px solid var(--border-subtle)',
              borderRadius: 'var(--radius-md)',
              padding: 14,
              fontSize: '0.85rem',
              color: 'var(--ink-secondary)',
            }}
          >
            <strong style={{ display: 'block', color: 'var(--ink-primary)', marginBottom: 6 }}>
              Direct attorney desk hours (ET / CT / PT)
            </strong>
            <div>Monday – Friday: 8:00 AM – 7:00 PM</div>
            <div>Saturday: 9:00 AM – 2:00 PM</div>
            <div>Sunday & overnight: Priority online callback queue</div>
          </div>

          <div style={{ display: 'grid', gap: 10 }}>
            <button
              type="button"
              className="btn btn--primary btn--full"
              autoFocus
              onClick={() => {
                onClose();
                onSwitchToIntake();
              }}
            >
              Queue 8:00 AM priority callback
            </button>
            <button type="button" className="btn btn--secondary btn--full" onClick={onClose}>
              Keep browsing
            </button>
          </div>
        </div>
      </NativeDialog>
    );
  }

  return (
    <NativeDialog
      open={open}
      onClose={onClose}
      narrow
      title="Direct intake line available"
      subtitle={targetLabel}
    >
      <div style={{ display: 'grid', gap: 16 }}>
        <div
          style={{
            background: 'var(--accent-primary-soft)',
            border: '1px solid var(--accent-primary-border)',
            borderRadius: 'var(--radius-md)',
            padding: 16,
            textAlign: 'center',
          }}
        >
          <div style={{ fontSize: '0.8rem', color: 'var(--accent-primary)', fontWeight: 600 }}>
            Estimated answer time: ~{selectedAttorney?.responseMinutes ?? 3} minutes
          </div>
          <div
            style={{
              fontFamily: 'var(--font-serif)',
              fontSize: '1.65rem',
              fontWeight: 600,
              margin: '6px 0 4px',
              color: 'var(--ink-primary)',
            }}
          >
            {number}
          </div>
          <div style={{ fontSize: '0.82rem', color: 'var(--ink-secondary)' }}>
            Confidential screening · Free · No obligation
          </div>
        </div>

        <div
          style={{
            display: 'flex',
            alignItems: 'center',
            gap: 8,
            fontSize: '0.84rem',
            color: 'var(--ink-secondary)',
          }}
        >
          <ShieldCheck size={16} aria-hidden="true" style={{ color: 'var(--accent-primary)', flexShrink: 0 }} />
          <span>Prototype preview: clicking Dial below simulates placing the call safely.</span>
        </div>

        <div style={{ display: 'grid', gap: 10 }}>
          <a
            href={`tel:${number.replace(/[^+\d]/g, '')}`}
            className="btn btn--primary btn--full"
            onClick={(e) => {
              e.preventDefault();
              onClose();
            }}
          >
            <PhoneCall size={17} aria-hidden="true" />
            Call {number}
          </a>
          <button
            type="button"
            className="btn btn--secondary btn--full"
            autoFocus
            onClick={() => {
              onClose();
              onSwitchToIntake();
            }}
          >
            Prefer a 3-field written callback?
          </button>
        </div>
      </div>
    </NativeDialog>
  );
}
