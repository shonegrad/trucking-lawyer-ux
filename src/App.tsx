import { useEffect, useMemo, useState } from 'react';
import {
  CheckCircle2,
  Clock,
  Eye,
  Layers,
  Moon,
  PhoneCall,
  Scale,
  ShieldCheck,
  Sun,
} from 'lucide-react';
import {
  ATTORNEYS,
  Attorney,
  CaseSpecialty,
  CORRIDOR_LOCATIONS,
  CorridorLocation,
  Country,
} from './data/directory';
import { GuidedLocationSearch } from './components/GuidedLocationSearch';
import { AttorneyCard } from './components/AttorneyCard';
import { IntakeDialog, IntakePreset } from './components/IntakeDialog';
import { CallDialog } from './components/CallDialog';
import { CredentialsDialog } from './components/CredentialsDialog';
import { FaqSection } from './components/FaqSection';
import { CompareView } from './components/CompareView';

type ViewMode = 'live' | 'compare';
type SortMode = 'response' | 'experience' | 'cross-border';

function readInitialUrlState() {
  if (typeof window === 'undefined') {
    return {
      view: 'live' as ViewMode,
      afterHours: false,
      a11y: false,
      city: null as CorridorLocation | null,
      openIntakePreset: null as IntakePreset | null,
    };
  }
  const params = new URLSearchParams(window.location.search);
  const view: ViewMode = params.get('view') === 'compare' ? 'compare' : 'live';
  const afterHours = params.get('hours') === 'after';
  const a11y = params.get('a11y') === '1';
  const citySlug = params.get('city')?.toLowerCase() ?? '';
  const city =
    CORRIDOR_LOCATIONS.find(
      (l) => l.id === citySlug || l.city.toLowerCase() === citySlug
    ) ?? null;
  const intakeParam = params.get('intake');
  const openIntakePreset: IntakePreset | null =
    intakeParam === 'prefilled' || intakeParam === 'missing-phone' || intakeParam === 'fresh'
      ? intakeParam
      : null;

  return { view, afterHours, a11y, city, openIntakePreset };
}

export default function App() {
  const initial = useMemo(() => readInitialUrlState(), []);

  const [viewMode, setViewMode] = useState<ViewMode>(initial.view);
  const [isAfterHours, setIsAfterHours] = useState<boolean>(initial.afterHours);
  const [a11yAudit, setA11yAudit] = useState<boolean>(initial.a11y);

  const [selectedLocation, setSelectedLocation] = useState<CorridorLocation | null>(
    initial.city
  );
  const [countryFilter, setCountryFilter] = useState<'ALL' | Country>('ALL');
  const [specialtyFilter, setSpecialtyFilter] = useState<'ALL' | CaseSpecialty>('ALL');
  const [sortBy, setSortBy] = useState<SortMode>('response');

  const [intakeOpen, setIntakeOpen] = useState<boolean>(Boolean(initial.openIntakePreset));
  const [intakePreset, setIntakePreset] = useState<IntakePreset>(
    initial.openIntakePreset ?? 'fresh'
  );
  const [selectedAttorney, setSelectedAttorney] = useState<Attorney | null>(
    initial.openIntakePreset ? ATTORNEYS[0] : null
  );
  const [callOpen, setCallOpen] = useState<boolean>(false);
  const [credentialsAttorney, setCredentialsAttorney] = useState<Attorney | null>(null);

  // Sync URL query params for shareable deep links from portfolio case study
  useEffect(() => {
    const params = new URLSearchParams();
    if (viewMode === 'compare') params.set('view', 'compare');
    if (isAfterHours) params.set('hours', 'after');
    if (a11yAudit) params.set('a11y', '1');
    if (selectedLocation) params.set('city', selectedLocation.city.toLowerCase());
    const qs = params.toString();
    const nextUrl = qs ? `${window.location.pathname}?${qs}` : window.location.pathname;
    window.history.replaceState(null, '', nextUrl);
  }, [viewMode, isAfterHours, a11yAudit, selectedLocation]);

  const filteredAttorneys = useMemo(() => {
    let list = [...ATTORNEYS];

    if (selectedLocation) {
      const exact = list.filter(
        (a) =>
          a.city.toLowerCase() === selectedLocation.city.toLowerCase() ||
          a.region === selectedLocation.region
      );
      // Keep regional matches first, plus cross-border counsel for that country if needed
      if (exact.length > 0) {
        const rest = list.filter(
          (a) => !exact.includes(a) && a.country === selectedLocation.country
        );
        list = [...exact, ...rest];
      } else {
        list = list.filter((a) => a.country === selectedLocation.country);
      }
    }

    if (countryFilter !== 'ALL') {
      list = list.filter((a) => a.country === countryFilter);
    }

    if (specialtyFilter !== 'ALL') {
      list = list.filter((a) => a.specialties.includes(specialtyFilter));
    }

    if (!selectedLocation) {
      if (sortBy === 'response') {
        list.sort((a, b) => a.responseMinutes - b.responseMinutes);
      } else if (sortBy === 'experience') {
        list.sort((a, b) => b.yearsExperience - a.yearsExperience);
      } else if (sortBy === 'cross-border') {
        list.sort((a, b) => Number(b.crossBorder) - Number(a.crossBorder));
      }
    }

    return list;
  }, [selectedLocation, countryFilter, specialtyFilter, sortBy]);

  const openIntakeFor = (attorney: Attorney | null, preset: IntakePreset = 'fresh') => {
    setSelectedAttorney(attorney);
    setIntakePreset(preset);
    setIntakeOpen(true);
  };

  return (
    <div data-a11y-audit={a11yAudit ? 'true' : 'false'}>
      <a href="#main-content" className="skip-link">
        Skip to main content
      </a>

      {/* Interactive Case Study Demo Bar */}
      <aside className="demo-bar" aria-label="Case study prototype controls">
        <div className="container demo-bar__inner">
          <div className="demo-bar__brand">
            <span className="demo-bar__badge">VLAH Demo</span>
            <span className="demo-bar__title">UX Under Pressure · Legal Directory</span>
          </div>

          <div className="demo-bar__controls">
            <div className="demo-segmented" role="group" aria-label="Prototype view mode">
              <button
                type="button"
                aria-pressed={viewMode === 'live'}
                onClick={() => setViewMode('live')}
              >
                Redesigned Directory
              </button>
              <button
                type="button"
                aria-pressed={viewMode === 'compare'}
                onClick={() => setViewMode('compare')}
              >
                <Layers size={14} aria-hidden="true" />
                Before vs. After
              </button>
            </div>

            <button
              type="button"
              className="demo-pill-btn"
              aria-pressed={isAfterHours}
              onClick={() => setIsAfterHours((v) => !v)}
              title="Simulate overnight crash after office hours"
            >
              {isAfterHours ? (
                <>
                  <Moon size={14} aria-hidden="true" />
                  After Hours (2:10 AM)
                </>
              ) : (
                <>
                  <Sun size={14} aria-hidden="true" />
                  Business Hours
                </>
              )}
            </button>

            <button
              type="button"
              className="demo-pill-btn demo-pill-btn--teal"
              aria-pressed={a11yAudit}
              onClick={() => setA11yAudit((v) => !v)}
              title="Highlight 44px tap targets and heading hierarchy"
            >
              <Eye size={14} aria-hidden="true" />
              A11y Audit
            </button>
          </div>
        </div>
      </aside>

      {a11yAudit && (
        <div className="a11y-banner" role="status">
          <div className="container">
            <strong>Accessibility Audit Overlay active:</strong> Dashed blue outlines confirm ≥ 44px touch targets and visible keyboard focus paths; shaded underlines confirm semantic H1–H3 heading hierarchy.
          </div>
        </div>
      )}

      {/* Calm Sticky Header */}
      <header className="site-header">
        <div className="container site-header__inner">
          <a
            href="#top"
            className="brand-lockup"
            onClick={(e) => {
              e.preventDefault();
              setViewMode('live');
              window.scrollTo({ top: 0, behavior: 'smooth' });
            }}
          >
            <span className="brand-mark" aria-hidden="true">
              <Scale size={18} />
            </span>
            <span className="brand-text">
              <span className="brand-name">TruckLawyers</span>
              <span className="brand-sub">North America · US &amp; Canada</span>
            </span>
          </a>

          {viewMode === 'live' && (
            <nav className="site-nav" aria-label="Primary navigation">
              <a href="#directory">Find Counsel</a>
              <a href="#evidence">72-Hour Evidence</a>
              <a href="#faq">FAQ</a>
              <a
                href="#compare"
                onClick={(e) => {
                  e.preventDefault();
                  setViewMode('compare');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
              >
                Before / After
              </a>
            </nav>
          )}

          <div className="header-actions">
            <span className={`status-pill${isAfterHours ? ' status-pill--after' : ''}`}>
              <span className="status-dot" aria-hidden="true" />
              {isAfterHours ? 'After-hours · 8 AM callback' : 'Counsel live · ~3 min avg'}
            </span>
            <button
              type="button"
              className="btn btn--primary btn--sm"
              onClick={() => openIntakeFor(null, 'fresh')}
            >
              Case Review
            </button>
          </div>
        </div>
      </header>

      {viewMode === 'compare' ? (
        <CompareView
          isAfterHours={isAfterHours}
          onOpenLiveIntake={(preset = 'prefilled') =>
            openIntakeFor(ATTORNEYS[0], preset)
          }
          onOpenCall={() => setCallOpen(true)}
          onSwitchToLive={() => {
            setViewMode('live');
            window.scrollTo({ top: 0, behavior: 'smooth' });
          }}
        />
      ) : (
        <main id="main-content">
          {/* Section 1: Calm First View */}
          <section className="hero" aria-labelledby="hero-heading">
            <div className="container hero__grid">
              <div>
                <div className="hero__eyebrow">
                  <ShieldCheck size={16} aria-hidden="true" />
                  Verified US &amp; Canadian Commercial Trucking Trial Counsel
                </div>
                <h1 id="hero-heading" className="hero__title">
                  Find a verified truck-accident lawyer near you.
                </h1>
                <p className="hero__subtitle">
                  Direct, confidential routing to bar-verified attorneys experienced in 18-wheeler collisions, federal FMCSA &amp; Canadian NSC safety rules, and rapid black-box evidence preservation.
                </p>

                <GuidedLocationSearch
                  selectedLocation={selectedLocation}
                  onSelectLocation={(loc) => {
                    setSelectedLocation(loc);
                    if (loc) setCountryFilter('ALL');
                  }}
                  onAfterSelect={() => {
                    document
                      .getElementById('directory')
                      ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                  }}
                />

                <ul className="proof-chips" aria-label="Service guarantees">
                  <li>
                    <CheckCircle2 size={16} aria-hidden="true" />
                    Verified bar admissions (US &amp; CA)
                  </li>
                  <li>
                    <Clock size={16} aria-hidden="true" />
                    {isAfterHours
                      ? 'Priority 8:00 AM callback queue'
                      : '~3 min average first response'}
                  </li>
                  <li>
                    <ShieldCheck size={16} aria-hidden="true" />
                    No fee unless compensation is recovered
                  </li>
                </ul>

                <div className="hero__cta-row">
                  <button
                    type="button"
                    className="btn btn--primary"
                    onClick={() => openIntakeFor(null, 'fresh')}
                  >
                    Request a free case review
                  </button>
                  <button
                    type="button"
                    className="btn btn--secondary"
                    onClick={() => setCallOpen(true)}
                  >
                    <PhoneCall size={16} aria-hidden="true" />
                    {isAfterHours ? 'Call desk (After hours)' : 'Call direct intake'}
                  </button>
                </div>
              </div>

              <div className="hero__media">
                <figure className="hero__figure">
                  <img
                    src="./images/hero-truck.webp"
                    alt="Commercial semi-truck traveling along a North American highway at sunrise"
                    width={1024}
                    height={768}
                    fetchPriority="high"
                  />
                  <figcaption className="hero__caption">
                    <span>
                      <strong>Major freight corridors covered:</strong> I-35, I-80, I-94, I-75, I-40, Hwy 401 &amp; Hwy 1
                    </span>
                    <span className="tag tag--teal">US &amp; CA</span>
                  </figcaption>
                </figure>
              </div>
            </div>
          </section>

          {/* Section 2: Directory & Trust Scaffolding */}
          <section id="directory" className="section" aria-labelledby="directory-heading">
            <div className="container">
              <div className="section-head">
                <div>
                  <h2 id="directory-heading" className="section-title">
                    {selectedLocation
                      ? `Verified trucking counsel near ${selectedLocation.label}`
                      : 'Verified North American trucking counsel'}
                  </h2>
                  <p className="section-lead">
                    Every listing surfaces bar admissions, representative outcomes, professional associations, and real response expectations upfront—never buried in sales copy.
                  </p>
                </div>
                <span style={{ fontSize: '0.88rem', color: 'var(--ink-muted)', fontWeight: 500 }}>
                  Showing {filteredAttorneys.length} of {ATTORNEYS.length} verified firms
                </span>
              </div>

              {selectedLocation && (
                <div className="active-location-banner" role="status">
                  <div>
                    <strong>Active corridor:</strong> {selectedLocation.label} — {selectedLocation.corridor}.
                    <span style={{ color: 'var(--ink-secondary)', marginLeft: 6 }}>
                      Your location will pre-fill automatically if you request a review.
                    </span>
                  </div>
                  <button
                    type="button"
                    className="btn btn--secondary btn--sm"
                    onClick={() => setSelectedLocation(null)}
                  >
                    Show all corridors
                  </button>
                </div>
              )}

              <div className="filter-bar" role="region" aria-label="Directory filters">
                <div className="filter-group" role="group" aria-label="Filter by country">
                  {(['ALL', 'US', 'CA'] as const).map((code) => (
                    <button
                      key={code}
                      type="button"
                      className="chip-btn"
                      aria-pressed={countryFilter === code}
                      onClick={() => {
                        setCountryFilter(code);
                        if (selectedLocation && code !== 'ALL' && selectedLocation.country !== code) {
                          setSelectedLocation(null);
                        }
                      }}
                    >
                      {code === 'ALL'
                        ? 'All North America'
                        : code === 'US'
                        ? 'United States'
                        : 'Canada'}
                    </button>
                  ))}
                </div>

                <div className="filter-group">
                  <label htmlFor="specialty-select" className="visually-hidden">
                    Case specialty
                  </label>
                  <select
                    id="specialty-select"
                    className="filter-select"
                    value={specialtyFilter}
                    onChange={(e) =>
                      setSpecialtyFilter(e.target.value as 'ALL' | CaseSpecialty)
                    }
                  >
                    <option value="ALL">All crash specialties</option>
                    <option value="18-Wheeler & Highway Crashes">18-Wheeler &amp; Highway</option>
                    <option value="Cross-Border Freight">Cross-Border Freight</option>
                    <option value="FMCSA / ELD Violations">FMCSA / ELD Violations</option>
                    <option value="Underride & Cargo Shift">Underride &amp; Cargo Shift</option>
                    <option value="Wrongful Death">Wrongful Death</option>
                  </select>

                  <label htmlFor="sort-select" className="visually-hidden">
                    Sort attorneys
                  </label>
                  <select
                    id="sort-select"
                    className="filter-select"
                    value={sortBy}
                    onChange={(e) => setSortBy(e.target.value as SortMode)}
                  >
                    <option value="response">Sort: Fastest callback</option>
                    <option value="experience">Sort: Most experience</option>
                    <option value="cross-border">Sort: Cross-border licensed</option>
                  </select>
                </div>
              </div>

              {filteredAttorneys.length === 0 ? (
                <div
                  style={{
                    background: 'var(--bg-surface)',
                    border: '1px solid var(--border-subtle)',
                    borderRadius: 'var(--radius-md)',
                    padding: 28,
                    textAlign: 'center',
                  }}
                >
                  <p style={{ margin: '0 0 12px', fontWeight: 600 }}>
                    No attorneys match that exact filter combination.
                  </p>
                  <button
                    type="button"
                    className="btn btn--secondary btn--sm"
                    onClick={() => {
                      setSelectedLocation(null);
                      setCountryFilter('ALL');
                      setSpecialtyFilter('ALL');
                    }}
                  >
                    Reset all filters
                  </button>
                </div>
              ) : (
                <div className="attorney-grid">
                  {filteredAttorneys.map((attorney) => (
                    <AttorneyCard
                      key={attorney.id}
                      attorney={attorney}
                      isAfterHours={isAfterHours}
                      onRequestReview={(a) => openIntakeFor(a, 'fresh')}
                      onViewCredentials={(a) => setCredentialsAttorney(a)}
                    />
                  ))}
                </div>
              )}
            </div>
          </section>

          {/* Section 3: How It Works & 72-Hour Evidence Preservation */}
          <section id="evidence" className="section section--surface" aria-labelledby="evidence-heading">
            <div className="container evidence-grid">
              <div>
                <h2 id="evidence-heading" className="section-title">
                  Built for calm action when evidence can vanish in days
                </h2>
                <p className="section-lead">
                  Commercial carriers deploy rapid-response defense teams within hours of a highway wreck. Our routing flow removes form friction so qualified counsel can issue preservation letters fast.
                </p>

                <ol className="step-list">
                  <li className="step-item">
                    <span className="step-num" aria-hidden="true">1</span>
                    <div>
                      <h3>Select your corridor &amp; share 3 quick facts</h3>
                      <p>
                        Your selected city and preferred attorney carry straight into the intake drawer—no re-typing addresses or 10-field questionnaires.
                      </p>
                    </div>
                  </li>
                  <li className="step-item">
                    <span className="step-num" aria-hidden="true">2</span>
                    <div>
                      <h3>Direct jurisdiction routing (~3 min avg)</h3>
                      <p>
                        Requests go straight to bar-verified counsel licensed in the crash state or province, with transparent 8:00 AM priority queuing overnight.
                      </p>
                    </div>
                  </li>
                  <li className="step-item">
                    <span className="step-num" aria-hidden="true">3</span>
                    <div>
                      <h3>Lock down ELD, dashcam &amp; carrier logs</h3>
                      <p>
                        Counsel evaluates liability across the driver, motor carrier, freight broker, and maintenance contractor before electronic records overwrite.
                      </p>
                    </div>
                  </li>
                </ol>
              </div>

              <aside className="evidence-card" aria-label="Commercial truck evidence preservation">
                <img
                  src="./images/detail-wheel.webp"
                  alt="Close-up of commercial semi-truck wheel assembly and chassis in motion"
                  width={1024}
                  height={768}
                  loading="lazy"
                />
                <div className="evidence-card__body">
                  <h3>What trucking counsel preserves first</h3>
                  <p>
                    Unlike standard passenger car collisions, commercial rigs carry regulated electronic and maintenance records that follow strict retention limits:
                  </p>
                  <ul className="evidence-bullets">
                    <li><strong>ECM / Black-Box Data:</strong> Speed, hard-braking, and throttle telemetry in the seconds before impact.</li>
                    <li><strong>ELD Hours-of-Service Logs:</strong> Federal FMCSA and Canadian NSC fatigue-rule compliance records.</li>
                    <li><strong>Driver Qualification &amp; CVOR / SAFER History:</strong> Prior inspection failures, brake defects, and negligent hiring trails.</li>
                  </ul>
                </div>
              </aside>
            </div>
          </section>

          {/* Section 4: Native <details> FAQ */}
          <FaqSection />

          {/* Section 5: Legal Disclosure */}
          <section className="section" style={{ paddingTop: 0 }} aria-label="Legal disclosure">
            <div className="container">
              <div className="disclosure-box">
                <h3>Important Directory &amp; Legal Advertising Disclosure</h3>
                <p>
                  TruckLawyers North America is a legal directory service connecting injured individuals with independent licensed attorneys across the United States and Canada. We are not a law firm and do not provide legal advice.
                </p>
                <p>
                  <strong>No Attorney-Client Relationship:</strong> Submitting a case review request or placing a call does not create an attorney-client relationship. Representation begins only after signing a written retainer agreement with a licensed firm. <strong>Representative Results:</strong> Outcomes shown in directory profiles are illustrative case examples; past verdicts and settlements do not guarantee future results.
                </p>
              </div>
            </div>
          </section>
        </main>
      )}

      {/* Footer */}
      <footer className="site-footer">
        <div className="container site-footer__inner">
          <span>
            © 2026 TruckLawyers North America · Interactive UX Prototype by{' '}
            <a href="https://nebojsa.design" target="_blank" rel="noreferrer">
              Nebojsa Despotovic (VLAH)
            </a>
          </span>
          <span>US &amp; Canadian Bar-Verified Directory Architecture</span>
        </div>
      </footer>

      {/* Sticky Mobile Action Bar */}
      {viewMode === 'live' && (
        <div className="mobile-sticky-bar" role="region" aria-label="Quick contact actions">
          <div className="mobile-sticky-bar__grid">
            <button
              type="button"
              className="btn btn--secondary btn--sm"
              onClick={() => setCallOpen(true)}
            >
              {isAfterHours ? (
                <>
                  <Clock size={16} aria-hidden="true" />
                  Call (After hrs)
                </>
              ) : (
                <>
                  <PhoneCall size={16} aria-hidden="true" />
                  Call now
                </>
              )}
            </button>
            <button
              type="button"
              className="btn btn--primary btn--sm"
              onClick={() => openIntakeFor(selectedAttorney, 'fresh')}
            >
              Request Case Review
            </button>
          </div>
        </div>
      )}

      {/* Native <dialog> Modals */}
      <IntakeDialog
        open={intakeOpen}
        onClose={() => setIntakeOpen(false)}
        selectedAttorney={selectedAttorney}
        selectedLocation={selectedLocation}
        isAfterHours={isAfterHours}
        preset={intakePreset}
        onClearAttorney={() => setSelectedAttorney(null)}
        onClearLocation={() => setSelectedLocation(null)}
      />

      <CallDialog
        open={callOpen}
        onClose={() => setCallOpen(false)}
        isAfterHours={isAfterHours}
        selectedAttorney={selectedAttorney}
        onSwitchToIntake={() => openIntakeFor(selectedAttorney, 'fresh')}
      />

      <CredentialsDialog
        attorney={credentialsAttorney}
        isAfterHours={isAfterHours}
        onClose={() => setCredentialsAttorney(null)}
        onRequestReview={(a) => openIntakeFor(a, 'fresh')}
      />
    </div>
  );
}
