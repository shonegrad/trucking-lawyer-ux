import { Award, Clock, Globe, MapPin, Scale } from 'lucide-react';
import { Attorney } from '../data/directory';
import { NativeDialog } from './NativeDialog';

interface CredentialsDialogProps {
  attorney: Attorney | null;
  isAfterHours: boolean;
  onClose: () => void;
  onRequestReview: (attorney: Attorney) => void;
}

export function CredentialsDialog({
  attorney,
  isAfterHours,
  onClose,
  onRequestReview,
}: CredentialsDialogProps) {
  if (!attorney) return null;

  return (
    <NativeDialog
      open={Boolean(attorney)}
      onClose={onClose}
      title={`${attorney.name}, ${attorney.credentials}`}
      subtitle={`${attorney.firm} · ${attorney.city}, ${attorney.region} (${attorney.country})`}
    >
      <div style={{ display: 'grid', gap: 18 }}>
        <div style={{ display: 'flex', flexWrap: 'wrap', gap: 8 }}>
          <span className="tag">
            <MapPin size={13} aria-hidden="true" />
            {attorney.corridor}
          </span>
          {attorney.crossBorder && (
            <span className="tag tag--teal">
              <Globe size={13} aria-hidden="true" />
              US–Canada Cross-Border Experience
            </span>
          )}
          <span className={`tag ${isAfterHours ? 'tag--amber' : 'tag--green'}`}>
            <Clock size={13} aria-hidden="true" />
            {isAfterHours
              ? attorney.afterHoursWindow
              : `~${attorney.responseMinutes} min avg callback`}
          </span>
        </div>

        <p style={{ margin: 0, color: 'var(--ink-secondary)', fontSize: '0.95rem' }}>
          {attorney.verifiedSummary}
        </p>

        <dl className="trust-list" style={{ margin: 0 }}>
          <div className="trust-list__row">
            <dt>
              <Scale size={14} aria-hidden="true" style={{ display: 'inline', verticalAlign: '-2px', marginRight: 5 }} />
              Bar admissions
            </dt>
            <dd>{attorney.barAdmissions.join(' · ')}</dd>
          </div>
          <div className="trust-list__row">
            <dt>
              <Award size={14} aria-hidden="true" style={{ display: 'inline', verticalAlign: '-2px', marginRight: 5 }} />
              Memberships
            </dt>
            <dd>{attorney.memberships.join(' · ')}</dd>
          </div>
          <div className="trust-list__row">
            <dt>Specialties</dt>
            <dd>{attorney.specialties.join(' · ')}</dd>
          </div>
          <div className="trust-list__row">
            <dt>Languages</dt>
            <dd>{attorney.languages.join(', ')}</dd>
          </div>
          <div className="trust-list__row">
            <dt>Office</dt>
            <dd>{attorney.officeAddress}</dd>
          </div>
        </dl>

        <div>
          <h2 style={{ fontSize: '0.95rem', margin: '0 0 8px' }}>
            Representative past results*
          </h2>
          <ul style={{ margin: 0, paddingLeft: 18, display: 'grid', gap: 6, fontSize: '0.88rem', color: 'var(--ink-secondary)' }}>
            {attorney.representativeResults.map((res, idx) => (
              <li key={idx}>{res}</li>
            ))}
          </ul>
          <p style={{ margin: '6px 0 0', fontSize: '0.76rem', color: 'var(--ink-muted)' }}>
            *Illustrative directory record. Past verdicts or settlements do not guarantee similar outcomes in future cases.
          </p>
        </div>

        <blockquote
          style={{
            margin: 0,
            padding: '14px 16px',
            borderLeft: '3px solid var(--accent-primary)',
            background: 'var(--bg-canvas)',
            borderRadius: '0 var(--radius-sm) var(--radius-sm) 0',
            fontSize: '0.9rem',
          }}
        >
          <p style={{ margin: '0 0 6px', fontStyle: 'italic', color: 'var(--ink-primary)' }}>
            “{attorney.clientNote.quote}”
          </p>
          <footer style={{ fontSize: '0.8rem', color: 'var(--ink-muted)' }}>
            — {attorney.clientNote.author}, {attorney.clientNote.caseContext}
          </footer>
        </blockquote>

        <div style={{ display: 'flex', flexWrap: 'wrap', gap: 10, justifyContent: 'flex-end' }}>
          <button type="button" className="btn btn--secondary" onClick={onClose}>
            Close
          </button>
          <button
            type="button"
            className="btn btn--primary"
            autoFocus
            onClick={() => {
              onClose();
              onRequestReview(attorney);
            }}
          >
            Request Case Review with {attorney.name}
          </button>
        </div>
      </div>
    </NativeDialog>
  );
}
