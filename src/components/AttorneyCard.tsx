import { Clock, Globe, MapPin, ShieldCheck } from 'lucide-react';
import { Attorney } from '../data/directory';

interface AttorneyCardProps {
  attorney: Attorney;
  isAfterHours: boolean;
  onRequestReview: (attorney: Attorney) => void;
  onViewCredentials: (attorney: Attorney) => void;
}

export function AttorneyCard({
  attorney,
  isAfterHours,
  onRequestReview,
  onViewCredentials,
}: AttorneyCardProps) {
  return (
    <article className="attorney-card" aria-label={`${attorney.name}, ${attorney.firm}`}>
      <div className="attorney-card__top">
        <div
          className="attorney-avatar"
          style={{ backgroundColor: attorney.accentHue }}
          aria-hidden="true"
        >
          {attorney.initials}
        </div>
        <div className="attorney-meta">
          <div className="attorney-name-row">
            <h3 className="attorney-name">{attorney.name}</h3>
            <span className="attorney-cred">{attorney.credentials}</span>
          </div>
          <p className="attorney-firm">{attorney.firm}</p>
          <div className="attorney-loc-row">
            <span style={{ display: 'inline-flex', alignItems: 'center', gap: 4 }}>
              <MapPin size={14} aria-hidden="true" />
              {attorney.city}, {attorney.region} ({attorney.country})
            </span>
            {attorney.crossBorder && (
              <span className="tag tag--teal">
                <Globe size={12} aria-hidden="true" />
                Cross-border
              </span>
            )}
            <span className={`tag ${isAfterHours ? 'tag--amber' : 'tag--green'}`}>
              <Clock size={12} aria-hidden="true" />
              {isAfterHours
                ? attorney.afterHoursWindow
                : `~${attorney.responseMinutes} min avg callback`}
            </span>
          </div>
        </div>
      </div>

      {/* Structured Trust Scaffolding (replaces vague credential paragraphs) */}
      <dl className="trust-list" aria-label="Verified counsel credentials">
        <div className="trust-list__row">
          <dt>Bar admissions</dt>
          <dd>{attorney.barAdmissions.join(' · ')}</dd>
        </div>
        <div className="trust-list__row">
          <dt>Past outcomes*</dt>
          <dd>{attorney.representativeResults[0]}</dd>
        </div>
        <div className="trust-list__row">
          <dt>Memberships</dt>
          <dd>{attorney.memberships.join(' · ')}</dd>
        </div>
        <div className="trust-list__row">
          <dt>Experience</dt>
          <dd>
            {attorney.yearsExperience} years · {attorney.languages.join(', ')}
          </dd>
        </div>
      </dl>

      <div className="attorney-card__actions">
        <button
          type="button"
          className="btn btn--primary btn--sm"
          onClick={() => onRequestReview(attorney)}
        >
          Request Case Review
        </button>
        <button
          type="button"
          className="btn btn--secondary btn--sm"
          onClick={() => onViewCredentials(attorney)}
        >
          <ShieldCheck size={16} aria-hidden="true" />
          View Credentials
        </button>
      </div>
    </article>
  );
}
