import { useState } from 'react';
import {
  AlertCircle,
  CheckCircle2,
  Clock,
  PhoneCall,
  XCircle,
} from 'lucide-react';
import { ATTORNEYS, CORRIDOR_LOCATIONS, VLAH_PROOF_METRICS } from '../data/directory';
import { matchLocations } from '../utils/fuzzy';

interface CompareViewProps {
  isAfterHours: boolean;
  onOpenLiveIntake: (preset?: 'prefilled' | 'missing-phone') => void;
  onOpenCall: () => void;
  onSwitchToLive: () => void;
}

export function CompareView({
  isAfterHours,
  onOpenLiveIntake,
  onOpenCall,
  onSwitchToLive,
}: CompareViewProps) {
  // Interactive mini-state for Before/After Guided Search
  const [beforeQuery, setBeforeQuery] = useState('Tornto');
  const [afterQuery, setAfterQuery] = useState('Tornto');
  const [afterPicked, setAfterPicked] = useState<string | null>(null);
  const afterMatches = matchLocations(afterQuery);

  // Interactive mini-state for Before/After Form comparison
  const [miniPhone, setMiniPhone] = useState('');
  const [miniError, setMiniError] = useState(true);
  const [miniSent, setMiniSent] = useState(false);

  // Interactive mini-state for Accessibility grid
  const [showTargetGrid, setShowTargetGrid] = useState(true);

  const sampleAttorney = ATTORNEYS[0];

  return (
    <main id="main-content" className="compare-page">
      <div className="container">
        <div className="compare-intro">
          <div className="hero__eyebrow">
            VLAH Case Study · Interactive Before vs. After Architecture
          </div>
          <h1 className="hero__title" style={{ marginBottom: 10 }}>
            UX Under Pressure: Five Redesign Decisions
          </h1>
          <p className="hero__subtitle" style={{ marginBottom: 16 }}>
            Someone searching for a truck-accident lawyer is often on a phone, injured, anxious, or calling late at night. Below are the five specific failure modes VLAH replaced across the North American legal directory—interactive so you can test each state directly.
          </p>
          <button
            type="button"
            className="btn btn--primary btn--sm"
            onClick={onSwitchToLive}
          >
            Explore the full redesigned directory →
          </button>
        </div>

        <nav className="compare-toc" aria-label="Comparison sections">
          <a href="#cmp-calm">1. Calm First View</a>
          <a href="#cmp-search">2. Guided Search</a>
          <a href="#cmp-form">3. Contextual Intake</a>
          <a href="#cmp-trust">4. Trust &amp; After-Hours</a>
          <a href="#cmp-a11y">5. Accessibility &amp; CLS</a>
          <a href="#cmp-outcomes">6. Measured Outcomes</a>
        </nav>

        {/* 1. Calm First View */}
        <section id="cmp-calm" className="compare-section" aria-labelledby="cmp-calm-h">
          <div className="compare-section__head">
            <div>
              <h2 id="cmp-calm-h">1. Calm first view</h2>
              <p>
                Eliminated rotating hero carousels and vague “Learn more” buttons in favor of one direct task and immediate proof.
              </p>
            </div>
          </div>

          <div className="compare-pair">
            <div className="compare-col compare-col--before">
              <span className="compare-label compare-label--before">
                <XCircle size={15} aria-hidden="true" />
                Before · Cluttered generic landing
              </span>
              <div className="phone-frame">
                <div
                  style={{
                    fontSize: '0.72rem',
                    textTransform: 'uppercase',
                    color: '#9a3412',
                    background: '#ffedd5',
                    padding: '4px 8px',
                    borderRadius: 4,
                    marginBottom: 10,
                    fontWeight: 600,
                  }}
                >
                  LIMITED TIME FREE CONSULTATION — ACT NOW!
                </div>
                <div style={{ fontSize: '1.02rem', fontWeight: 700, marginBottom: 8 }}>
                  Welcome to Our Legal Resource Center
                </div>
                <div style={{ display: 'flex', flexWrap: 'wrap', gap: 6, marginBottom: 10 }}>
                  <span className="tag">Learn more</span>
                  <span className="tag">Our mission</span>
                  <span className="tag">How it works</span>
                </div>
                <div
                  style={{
                    height: 82,
                    border: '2px dashed var(--border-strong)',
                    borderRadius: 8,
                    display: 'grid',
                    placeItems: 'center',
                    color: 'var(--ink-muted)',
                    fontSize: '0.82rem',
                    marginBottom: 10,
                  }}
                >
                  Auto-advancing stock carousel (LCP 3.8s)
                </div>
                <button type="button" className="btn btn--secondary btn--sm" disabled>
                  Explore Portal
                </button>
              </div>
            </div>

            <div className="compare-col compare-col--after">
              <span className="compare-label compare-label--after">
                <CheckCircle2 size={15} aria-hidden="true" />
                After · Calm, single-action clarity
              </span>
              <div className="phone-frame">
                <div
                  style={{
                    fontFamily: 'var(--font-serif)',
                    fontSize: '1.35rem',
                    lineHeight: 1.2,
                    fontWeight: 600,
                    marginBottom: 8,
                  }}
                >
                  Find a verified truck-accident lawyer near you
                </div>
                <p style={{ margin: '0 0 12px', fontSize: '0.85rem', color: 'var(--ink-secondary)' }}>
                  Direct access to US &amp; Canadian trucking trial counsel. No call-center scripts.
                </p>
                <div style={{ display: 'flex', flexWrap: 'wrap', gap: 6, marginBottom: 14 }}>
                  <span className="tag tag--teal">Verified bar admissions</span>
                  <span className="tag tag--green">~3 min avg callback</span>
                  <span className="tag">No fee unless recovery</span>
                </div>
                <button
                  type="button"
                  className="btn btn--primary btn--sm"
                  onClick={() => onOpenLiveIntake('prefilled')}
                >
                  Request a free case review
                </button>
              </div>
            </div>
          </div>
        </section>

        {/* 2. Guided Search */}
        <section id="cmp-search" className="compare-section" aria-labelledby="cmp-search-h">
          <div className="compare-section__head">
            <div>
              <h2 id="cmp-search-h">2. Guided location search</h2>
              <p>
                Stressed mobile users mistype city names. Try typing <code>Tornto</code>, <code>Ausitn</code>, or <code>78701</code> in both boxes below.
              </p>
            </div>
          </div>

          <div className="compare-pair">
            <div className="compare-col compare-col--before">
              <span className="compare-label compare-label--before">
                <XCircle size={15} aria-hidden="true" />
                Before · Exact-string free-type box
              </span>
              <div className="phone-frame">
                <div className="field">
                  <label htmlFor="cmp-before-city">Enter full city name</label>
                  <input
                    id="cmp-before-city"
                    type="text"
                    value={beforeQuery}
                    onChange={(e) => setBeforeQuery(e.target.value)}
                  />
                </div>
                <div
                  style={{
                    marginTop: 10,
                    padding: 10,
                    borderRadius: 6,
                    background: 'var(--status-danger-bg)',
                    color: 'var(--status-danger)',
                    fontSize: '0.82rem',
                  }}
                >
                  {CORRIDOR_LOCATIONS.some(
                    (l) => l.city.toLowerCase() === beforeQuery.trim().toLowerCase()
                  )
                    ? 'Exact match found.'
                    : `0 results for “${beforeQuery}”. Check spelling and try again.`}
                </div>
              </div>
            </div>

            <div className="compare-col compare-col--after">
              <span className="compare-label compare-label--after">
                <CheckCircle2 size={15} aria-hidden="true" />
                After · Fuzzy autosuggest + corridor chips
              </span>
              <div className="phone-frame">
                <div className="field">
                  <label htmlFor="cmp-after-city">City, ZIP/postal, or corridor</label>
                  <input
                    id="cmp-after-city"
                    type="text"
                    value={afterQuery}
                    onChange={(e) => {
                      setAfterQuery(e.target.value);
                      setAfterPicked(null);
                    }}
                  />
                </div>
                <div style={{ display: 'flex', flexWrap: 'wrap', gap: 6, marginTop: 10 }}>
                  {['Toronto, ON', 'Austin, TX', 'Chicago, IL'].map((city) => (
                    <button
                      key={city}
                      type="button"
                      className="quick-tag-btn"
                      onClick={() => {
                        setAfterQuery(city);
                        setAfterPicked(city);
                      }}
                    >
                      {city}
                    </button>
                  ))}
                </div>
                {afterMatches.length > 0 && !afterPicked && (
                  <div
                    style={{
                      marginTop: 10,
                      border: '1px solid var(--border-subtle)',
                      borderRadius: 8,
                      padding: 6,
                      display: 'grid',
                      gap: 4,
                    }}
                  >
                    {afterMatches.slice(0, 3).map((m) => (
                      <button
                        key={m.location.id}
                        type="button"
                        onClick={() => {
                          setAfterQuery(m.location.label);
                          setAfterPicked(m.location.label);
                        }}
                        style={{
                          textAlign: 'left',
                          border: 0,
                          background: 'var(--bg-canvas)',
                          padding: '8px 10px',
                          borderRadius: 6,
                          cursor: 'pointer',
                        }}
                      >
                        <div style={{ fontWeight: 600, fontSize: '0.86rem' }}>{m.location.label}</div>
                        <div style={{ fontSize: '0.76rem', color: 'var(--ink-muted)' }}>{m.reason}</div>
                      </button>
                    ))}
                  </div>
                )}
                {afterPicked && (
                  <p style={{ margin: '10px 0 0', fontSize: '0.84rem', color: 'var(--status-success)', fontWeight: 600 }}>
                    ✓ Showing verified counsel for {afterPicked} (context carries into intake)
                  </p>
                )}
              </div>
            </div>
          </div>
        </section>

        {/* 3. Forms that behave like humans */}
        <section id="cmp-form" className="compare-section" aria-labelledby="cmp-form-h">
          <div className="compare-section__head">
            <div>
              <h2 id="cmp-form-h">3. Forms that behave like humans</h2>
              <p>
                Collapsed an 8-field generic intake wall into 3 context-carrying fields with inline error recovery, raising completion from 33% to 47%.
              </p>
            </div>
          </div>

          <div className="compare-pair">
            <div className="compare-col compare-col--before">
              <span className="compare-label compare-label--before">
                <XCircle size={15} aria-hidden="true" />
                Before · 8-field wall + disconnected error banner
              </span>
              <div className="phone-frame" style={{ display: 'grid', gap: 8, fontSize: '0.82rem' }}>
                <div
                  style={{
                    padding: '8px 10px',
                    borderRadius: 6,
                    background: 'var(--status-danger-bg)',
                    border: '1px solid var(--status-danger-border)',
                    color: 'var(--status-danger)',
                  }}
                >
                  Please fix the highlighted fields below.
                </div>
                {[
                  'Full Name *',
                  'Email Address *',
                  'Phone Number *',
                  'City *',
                  'State / Province *',
                  'ZIP / Postal Code *',
                  'Practice Area *',
                  'Detailed Incident Narrative *',
                ].map((label) => (
                  <div
                    key={label}
                    style={{
                      display: 'flex',
                      justifyContent: 'space-between',
                      padding: '6px 10px',
                      border: '1px solid var(--border-subtle)',
                      borderRadius: 6,
                      color: 'var(--ink-muted)',
                    }}
                  >
                    <span>{label}</span>
                    <span>Empty</span>
                  </div>
                ))}
              </div>
            </div>

            <div className="compare-col compare-col--after">
              <span className="compare-label compare-label--after">
                <CheckCircle2 size={15} aria-hidden="true" />
                After · 3 fields + carried context + inline recovery
              </span>
              <div className="phone-frame">
                <div className="context-chips" style={{ marginBottom: 12 }}>
                  <span className="context-chip">Counsel: {sampleAttorney.name}</span>
                  <span className="context-chip">Jurisdiction: Toronto, ON</span>
                </div>
                <div className="form-stack" style={{ gap: 12 }}>
                  <div className="field">
                    <label htmlFor="cmp-mini-name">Full name</label>
                    <input id="cmp-mini-name" type="text" defaultValue="Jordan Alvarez" />
                  </div>
                  <div className="field">
                    <label htmlFor="cmp-mini-phone">Phone number</label>
                    <span className="field-hint">Type any 10 digits to see live recovery</span>
                    <input
                      id="cmp-mini-phone"
                      type="tel"
                      value={miniPhone}
                      placeholder="(416) 555-0192"
                      className={miniError ? 'is-invalid' : undefined}
                      aria-invalid={miniError ? 'true' : 'false'}
                      onChange={(e) => {
                        const val = e.target.value;
                        setMiniPhone(val);
                        setMiniError(val.replace(/\D/g, '').length < 10);
                        setMiniSent(false);
                      }}
                    />
                    {miniError && (
                      <div className="field-error">
                        <AlertCircle size={15} role="img" aria-label="Error" />
                        <span>Enter a valid 10-digit phone number.</span>
                      </div>
                    )}
                  </div>
                  <div style={{ display: 'flex', flexWrap: 'wrap', gap: 8 }}>
                    <button
                      type="button"
                      className="btn btn--primary btn--sm"
                      onClick={() => {
                        if (!miniError) setMiniSent(true);
                      }}
                    >
                      {miniSent ? '✓ Request sent' : 'Test inline submit'}
                    </button>
                    <button
                      type="button"
                      className="btn btn--secondary btn--sm"
                      onClick={() => onOpenLiveIntake('missing-phone')}
                    >
                      Open full modal demo
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* 4. Trust Scaffolding & After-Hours */}
        <section id="cmp-trust" className="compare-section" aria-labelledby="cmp-trust-h">
          <div className="compare-section__head">
            <div>
              <h2 id="cmp-trust-h">4. Trust scaffolding &amp; after-hours resilience</h2>
              <p>
                Replaced generic marketing prose with scannable bar admissions and an honest sticky mobile bar that adapts when offices are closed.
              </p>
            </div>
          </div>

          <div className="compare-pair">
            <div className="compare-col compare-col--before">
              <span className="compare-label compare-label--before">
                <XCircle size={15} aria-hidden="true" />
                Before · Unverified wall of text + buried CTA
              </span>
              <div className="phone-frame">
                <p style={{ margin: '0 0 14px', fontSize: '0.84rem', color: 'var(--ink-secondary)' }}>
                  Our attorneys have extensive experience in personal injury law with bar admissions in multiple states and provinces. We have achieved significant results for clients and belong to respected legal organizations. Contact us to learn more.
                </p>
                <div style={{ textAlign: 'center' }}>
                  <button type="button" className="btn btn--secondary btn--sm" disabled>
                    Contact us
                  </button>
                </div>
              </div>
            </div>

            <div className="compare-col compare-col--after">
              <span className="compare-label compare-label--after">
                <CheckCircle2 size={15} aria-hidden="true" />
                After · Scannable proof + adaptive sticky bar
              </span>
              <div className="phone-frame" style={{ display: 'grid', gap: 12 }}>
                <dl className="trust-list" style={{ margin: 0 }}>
                  <div className="trust-list__row">
                    <dt>Bar admissions</dt>
                    <dd>{sampleAttorney.barAdmissions.join(' · ')}</dd>
                  </div>
                  <div className="trust-list__row">
                    <dt>Past outcomes*</dt>
                    <dd>{sampleAttorney.representativeResults[0]}</dd>
                  </div>
                  <div className="trust-list__row">
                    <dt>Memberships</dt>
                    <dd>{sampleAttorney.memberships.join(' · ')}</dd>
                  </div>
                </dl>

                {/* Inline preview of the Sticky Mobile Bar */}
                <div
                  style={{
                    borderTop: '1px solid var(--border-strong)',
                    paddingTop: 10,
                    display: 'grid',
                    gridTemplateColumns: '1fr 1.2fr',
                    gap: 8,
                  }}
                >
                  <button type="button" className="btn btn--secondary btn--sm" onClick={onOpenCall}>
                    {isAfterHours ? (
                      <>
                        <Clock size={15} aria-hidden="true" />
                        Call (After hours)
                      </>
                    ) : (
                      <>
                        <PhoneCall size={15} aria-hidden="true" />
                        Call now
                      </>
                    )}
                  </button>
                  <button
                    type="button"
                    className="btn btn--primary btn--sm"
                    onClick={() => onOpenLiveIntake('prefilled')}
                  >
                    Case review
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* 5. Accessibility & CLS */}
        <section id="cmp-a11y" className="compare-section" aria-labelledby="cmp-a11y-h">
          <div className="compare-section__head">
            <div>
              <h2 id="cmp-a11y-h">5. Accessibility, tap targets &amp; zero-CLS stability</h2>
              <p>
                Enforced WCAG AA contrast, 44px+ hit areas, visible 2.5px keyboard focus rings, and explicit media dimensions to stop layout jumps.
              </p>
            </div>
            <label style={{ display: 'inline-flex', alignItems: 'center', gap: 8, fontSize: '0.85rem', fontWeight: 500 }}>
              <input
                type="checkbox"
                checked={showTargetGrid}
                onChange={(e) => setShowTargetGrid(e.target.checked)}
              />
              Highlight 44px target rules
            </label>
          </div>

          <div className="compare-pair">
            <div className="compare-col compare-col--before">
              <span className="compare-label compare-label--before">
                <XCircle size={15} aria-hidden="true" />
                Before · Cramped targets &amp; layout shift (CLS 0.18)
              </span>
              <div className="phone-frame" style={{ display: 'grid', gap: 12 }}>
                <div>
                  <div style={{ fontSize: '0.78rem', fontWeight: 600, color: 'var(--ink-muted)' }}>
                    Flat heading scale (H1 ≈ Body)
                  </div>
                  <div style={{ fontSize: '0.88rem', color: '#7b8794' }}>
                    Truck Accident Lawyers — Get Help Today
                  </div>
                </div>
                <div>
                  <div style={{ fontSize: '0.78rem', fontWeight: 600, marginBottom: 6 }}>
                    30px cramped mobile links
                  </div>
                  <div style={{ display: 'flex', gap: 6 }}>
                    <span
                      style={{
                        display: 'inline-grid',
                        placeItems: 'center',
                        width: 30,
                        height: 30,
                        border: '1px solid var(--status-danger)',
                        fontSize: '0.72rem',
                        color: 'var(--status-danger)',
                      }}
                    >
                      30px
                    </span>
                    <span
                      style={{
                        display: 'inline-grid',
                        placeItems: 'center',
                        width: 30,
                        height: 30,
                        border: '1px solid var(--status-danger)',
                        fontSize: '0.72rem',
                        color: 'var(--status-danger)',
                      }}
                    >
                      30px
                    </span>
                  </div>
                </div>
                <div style={{ border: '1px solid var(--border-subtle)', borderRadius: 6, overflow: 'hidden', fontSize: '0.78rem' }}>
                  <div style={{ padding: 6, background: 'var(--bg-subtle)' }}>Header</div>
                  <div style={{ padding: 6, background: '#fef08a', color: '#854d0e' }}>
                    Late-loading ad/cookie banner pushes CTA down ↓
                  </div>
                  <div style={{ padding: 6 }}>Primary CTA shifts mid-tap</div>
                </div>
              </div>
            </div>

            <div className="compare-col compare-col--after">
              <span className="compare-label compare-label--after">
                <CheckCircle2 size={15} aria-hidden="true" />
                After · Clear scale, 44px+ targets &amp; locked CLS (0.04)
              </span>
              <div className="phone-frame" style={{ display: 'grid', gap: 12 }}>
                <div>
                  <div style={{ fontFamily: 'var(--font-serif)', fontSize: '1.25rem', fontWeight: 600 }}>
                    Clear H1 hierarchy (≥ 7:1 contrast)
                  </div>
                  <div style={{ fontSize: '0.9rem', color: 'var(--ink-secondary)' }}>
                    16px body copy at 1.55 line-height for readability under stress.
                  </div>
                </div>
                <div>
                  <div style={{ fontSize: '0.78rem', fontWeight: 600, marginBottom: 6 }}>
                    Minimum 44×44px touch targets
                  </div>
                  <div style={{ display: 'flex', gap: 8 }}>
                    <button
                      type="button"
                      className="btn btn--secondary btn--sm"
                      style={
                        showTargetGrid
                          ? { outline: '2px dashed #0284c7', outlineOffset: 2 }
                          : undefined
                      }
                    >
                      44px OK
                    </button>
                    <button
                      type="button"
                      className="btn btn--primary btn--sm"
                      style={
                        showTargetGrid
                          ? { outline: '2px dashed #0284c7', outlineOffset: 2 }
                          : undefined
                      }
                    >
                      44px OK
                    </button>
                  </div>
                </div>
                <div style={{ border: '1px solid var(--border-subtle)', borderRadius: 6, overflow: 'hidden', fontSize: '0.78rem' }}>
                  <div style={{ padding: 6, background: 'var(--bg-subtle)' }}>Stable sticky header</div>
                  <div style={{ padding: 6, background: 'var(--status-success-bg)', color: 'var(--status-success)' }}>
                    Explicit width/height &amp; fetchpriority=&quot;high&quot; — zero layout shift
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* 6. Verified Outcomes */}
        <section id="cmp-outcomes" className="compare-section" aria-labelledby="cmp-outcomes-h">
          <div className="compare-section__head">
            <div>
              <h2 id="cmp-outcomes-h">6. Measured VLAH client outcomes</h2>
              <p>
                Performance, conversion, and response-speed gains recorded after shipping the redesigned North American legal directory.
              </p>
            </div>
          </div>

          <div className="metrics-grid">
            {VLAH_PROOF_METRICS.map((m) => (
              <div key={m.id} className="metric-card">
                <div className="metric-card__label">{m.label}</div>
                <div className="metric-card__vals">
                  <span className="metric-card__before">{m.before}</span>
                  <span className="metric-card__after">{m.after}</span>
                  <span className="metric-card__delta">{m.delta}</span>
                </div>
                <div className="metric-card__detail">{m.detail}</div>
              </div>
            ))}
          </div>
        </section>
      </div>
    </main>
  );
}
