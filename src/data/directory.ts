export type Country = 'US' | 'CA';

export type CaseSpecialty =
  | '18-Wheeler & Highway Crashes'
  | 'Wrongful Death'
  | 'Cross-Border Freight'
  | 'Underride & Cargo Shift'
  | 'FMCSA / ELD Violations';

export interface CorridorLocation {
  id: string;
  label: string;
  city: string;
  region: string;
  country: Country;
  corridor: string;
  postalPrefixes: string[];
  aliases: string[];
}

export interface Attorney {
  id: string;
  name: string;
  credentials: string;
  firm: string;
  initials: string;
  accentHue: string;
  city: string;
  region: string;
  country: Country;
  corridor: string;
  crossBorder: boolean;
  yearsExperience: number;
  responseMinutes: number;
  afterHoursWindow: string;
  barAdmissions: string[];
  representativeResults: string[];
  memberships: string[];
  specialties: CaseSpecialty[];
  languages: string[];
  verifiedSummary: string;
  clientNote: {
    quote: string;
    author: string;
    caseContext: string;
  };
  officeAddress: string;
  directLine: string;
}

export interface FAQItem {
  id: string;
  question: string;
  summary: string;
  bullets: string[];
  note?: string;
}

export interface ProofMetric {
  id: string;
  label: string;
  before: string;
  after: string;
  delta: string;
  detail: string;
}

export const CORRIDOR_LOCATIONS: CorridorLocation[] = [
  {
    id: 'toronto-on',
    label: 'Toronto, ON',
    city: 'Toronto',
    region: 'ON',
    country: 'CA',
    corridor: 'Hwy 401 & QEW Freight Corridor',
    postalPrefixes: ['M4', 'M5', 'M6', 'M1', 'M2', 'M3', 'M8', 'M9'],
    aliases: ['gta', 'ontario', 'scarborough', 'north york', 'etobicoke', '401'],
  },
  {
    id: 'mississauga-on',
    label: 'Mississauga / GTA, ON',
    city: 'Mississauga',
    region: 'ON',
    country: 'CA',
    corridor: 'Hwy 401 / 407 / Pearson Logistics Hub',
    postalPrefixes: ['L4', 'L5', 'L6'],
    aliases: ['brampton', 'peel', 'oakville', 'ontario', 'pearson'],
  },
  {
    id: 'austin-tx',
    label: 'Austin, TX',
    city: 'Austin',
    region: 'TX',
    country: 'US',
    corridor: 'I-35 NAFTA Freight Corridor',
    postalPrefixes: ['787', '786'],
    aliases: ['texas', 'i-35', 'i35', 'round rock', 'central texas'],
  },
  {
    id: 'dallas-tx',
    label: 'Dallas–Fort Worth, TX',
    city: 'Dallas',
    region: 'TX',
    country: 'US',
    corridor: 'I-20 / I-35E / I-45 Junction',
    postalPrefixes: ['752', '750', '751', '760', '761'],
    aliases: ['dfw', 'fort worth', 'texas', 'arlington'],
  },
  {
    id: 'chicago-il',
    label: 'Chicago, IL',
    city: 'Chicago',
    region: 'IL',
    country: 'US',
    corridor: 'I-80 / I-90 / I-94 Midwest Hub',
    postalPrefixes: ['606', '600', '601', '604', '605'],
    aliases: ['illinois', 'cook county', 'midwest', 'i-94', 'i-80'],
  },
  {
    id: 'atlanta-ga',
    label: 'Atlanta, GA',
    city: 'Atlanta',
    region: 'GA',
    country: 'US',
    corridor: 'I-75 / I-85 / I-285 Perimeter',
    postalPrefixes: ['303', '300', '301', '302'],
    aliases: ['georgia', 'i-285', 'i-75', 'fulton'],
  },
  {
    id: 'nashville-tn',
    label: 'Nashville, TN',
    city: 'Nashville',
    region: 'TN',
    country: 'US',
    corridor: 'I-40 / I-65 / I-24 Freight Triangle',
    postalPrefixes: ['372', '370', '371'],
    aliases: ['tennessee', 'i-40', 'i-65', 'memphis', 'knoxville'],
  },
  {
    id: 'vancouver-bc',
    label: 'Vancouver, BC',
    city: 'Vancouver',
    region: 'BC',
    country: 'CA',
    corridor: 'Hwy 1 / Port of Vancouver / I-5 Border',
    postalPrefixes: ['V5', 'V6', 'V3', 'V4'],
    aliases: ['british columbia', 'surrey', 'burnaby', 'lower mainland', 'bc'],
  },
  {
    id: 'montreal-qc',
    label: 'Montreal, QC',
    city: 'Montreal',
    region: 'QC',
    country: 'CA',
    corridor: 'Autoroute 20 / 40 & I-87 Corridor',
    postalPrefixes: ['H1', 'H2', 'H3', 'H4'],
    aliases: ['quebec', 'laval', 'montreal', 'qc'],
  },
  {
    id: 'houston-tx',
    label: 'Houston, TX',
    city: 'Houston',
    region: 'TX',
    country: 'US',
    corridor: 'I-10 / Port of Houston Energy Freight',
    postalPrefixes: ['770', '773', '774', '775'],
    aliases: ['texas', 'i-10', 'port of houston', 'katy'],
  },
];

export const ATTORNEYS: Attorney[] = [
  {
    id: 'elena-vance',
    name: 'Elena Vance',
    credentials: 'LL.B., J.D.',
    firm: 'Vance & Halstead Litigation',
    initials: 'EV',
    accentHue: '#0F4C5C',
    city: 'Toronto',
    region: 'ON',
    country: 'CA',
    corridor: 'Hwy 401 & Cross-Border (ON / MI / NY)',
    crossBorder: true,
    yearsExperience: 17,
    responseMinutes: 3,
    afterHoursWindow: 'Callback by 8:00 AM ET',
    barAdmissions: ['Law Society of Ontario (LSO #54819K)', 'New York State Bar'],
    representativeResults: [
      '$3.4M mediated resolution — Highway 401 commercial multi-vehicle pileup',
      '$1.9M settlement — cross-border carrier fatigue & ELD falsification claim',
    ],
    memberships: [
      'Ontario Trial Lawyers Association (OTLA)',
      'Academy of Truck Accident Attorneys (ATAA)',
    ],
    specialties: [
      'Cross-Border Freight',
      '18-Wheeler & Highway Crashes',
      'FMCSA / ELD Violations',
    ],
    languages: ['English', 'French'],
    verifiedSummary:
      'Focuses on catastrophic commercial transport collisions along Ontario Highway 401 and US–Canada border crossings, coordinating statutory accident benefits (SABS) alongside tort claims.',
    clientNote: {
      quote:
        'They sent an evidence preservation letter to the carrier within six hours of our first call and explained Ontario and US insurance coverage without legal jargon.',
      author: 'Mark D.',
      caseContext: 'Hwy 401 tractor-trailer collision, Toronto',
    },
    officeAddress: '181 Bay Street, Suite 2400, Toronto, ON',
    directLine: '+1 (416) 555-0148',
  },
  {
    id: 'marcus-delgado',
    name: 'Marcus Delgado',
    credentials: 'J.D., Board Certified',
    firm: 'Delgado Commercial Trial Group',
    initials: 'MD',
    accentHue: '#1E3A5F',
    city: 'Austin',
    region: 'TX',
    country: 'US',
    corridor: 'I-35 Corridor (Austin / San Antonio)',
    crossBorder: true,
    yearsExperience: 19,
    responseMinutes: 2,
    afterHoursWindow: 'Callback by 8:00 AM CT',
    barAdmissions: [
      'State Bar of Texas (#24058192)',
      'U.S. District Court — Western District of Texas',
    ],
    representativeResults: [
      '$4.8M verdict — I-35 nighttime underride collision with defective rear guard',
      '$2.1M settlement — oilfield flatbed cargo shift & negligent broker hiring',
    ],
    memberships: [
      'NBTA Board Certified in Truck Accident Law',
      'AAJ Interstate Trucking Litigation Group',
    ],
    specialties: [
      '18-Wheeler & Highway Crashes',
      'Underride & Cargo Shift',
      'FMCSA / ELD Violations',
    ],
    languages: ['English', 'Spanish'],
    verifiedSummary:
      'Former commercial fleet defense litigator who now represents injured motorists exclusively in Texas I-35 and cross-border freight crashes.',
    clientNote: {
      quote:
        'After my wreck on I-35 I could barely type on my phone. Marcus called back in minutes and handled the trucking insurer before they could pressure me into a statement.',
      author: 'Carlos R.',
      caseContext: 'I-35 18-wheeler rear-end crash, Austin',
    },
    officeAddress: '600 Congress Ave, Suite 1400, Austin, TX',
    directLine: '+1 (512) 555-0193',
  },
  {
    id: 'rachel-brennan',
    name: 'Rachel Brennan',
    credentials: 'J.D.',
    firm: 'Brennan & Okafor LLP',
    initials: 'RB',
    accentHue: '#2B4C3F',
    city: 'Chicago',
    region: 'IL',
    country: 'US',
    corridor: 'I-80 / I-90 / I-94 Midwest Freight Hub',
    crossBorder: false,
    yearsExperience: 14,
    responseMinutes: 3,
    afterHoursWindow: 'Callback by 8:00 AM CT',
    barAdmissions: [
      'Illinois ARDC (#6304189)',
      'State Bar of Indiana',
      'State Bar of Wisconsin',
    ],
    representativeResults: [
      '$3.1M settlement — I-94 winter jackknife collision involving hours-of-service breach',
      '$1.65M recovery — municipal delivery truck blind-spot pedestrian impact',
    ],
    memberships: [
      'Academy of Truck Accident Attorneys (ATAA)',
      'Illinois Trial Lawyers Association',
    ],
    specialties: [
      '18-Wheeler & Highway Crashes',
      'FMCSA / ELD Violations',
      'Wrongful Death',
    ],
    languages: ['English', 'Polish'],
    verifiedSummary:
      'Specializes in rapid ECM/black-box downloads, telematics subpoenas, and multi-carrier liability across the Chicago–Gary–Milwaukee freight corridor.',
    clientNote: {
      quote:
        'She walked our family through every step of the black-box inspection and never rushed us when my husband was still in the ICU.',
      author: 'Hannah K.',
      caseContext: 'I-94 commercial tractor crash, Chicago',
    },
    officeAddress: '155 N Wacker Drive, Suite 1900, Chicago, IL',
    directLine: '+1 (312) 555-0174',
  },
  {
    id: 'david-chen-llp',
    name: 'David Chen',
    credentials: 'J.D., LL.M.',
    firm: 'Pacific Corridor Injury Counsel',
    initials: 'DC',
    accentHue: '#3D405B',
    city: 'Vancouver',
    region: 'BC',
    country: 'CA',
    corridor: 'Hwy 1 / Port of Vancouver / I-5',
    crossBorder: true,
    yearsExperience: 15,
    responseMinutes: 4,
    afterHoursWindow: 'Callback by 8:00 AM PT',
    barAdmissions: [
      'Law Society of British Columbia',
      'Washington State Bar Association',
    ],
    representativeResults: [
      '$2.7M cross-border resolution — US-domiciled container carrier crash on Hwy 1',
      '$1.4M settlement — logging & port drayage brake failure collision',
    ],
    memberships: [
      'Trial Lawyers Association of BC (TLABC)',
      'ATAA Cross-Border Committee',
    ],
    specialties: [
      'Cross-Border Freight',
      'Underride & Cargo Shift',
      '18-Wheeler & Highway Crashes',
    ],
    languages: ['English', 'Mandarin', 'Cantonese'],
    verifiedSummary:
      'Dual-licensed in British Columbia and Washington State, focusing on port drayage, cross-border commercial carriers, and exceptions to no-fault limits where out-of-province defendants apply.',
    clientNote: {
      quote:
        'Because the truck was registered in Washington and the crash happened near Surrey, other firms turned us away. David knew both jurisdictions cold.',
      author: 'Priya S.',
      caseContext: 'Hwy 1 container truck collision, Lower Mainland',
    },
    officeAddress: '1055 West Georgia St, Suite 2100, Vancouver, BC',
    directLine: '+1 (604) 555-0162',
  },
  {
    id: 'simone-alvarez',
    name: 'Simone Alvarez',
    credentials: 'J.D.',
    firm: 'Alvarez & Mercer Trial Lawyers',
    initials: 'SA',
    accentHue: '#5C3A21',
    city: 'Atlanta',
    region: 'GA',
    country: 'US',
    corridor: 'I-75 / I-85 / I-285 Perimeter',
    crossBorder: false,
    yearsExperience: 21,
    responseMinutes: 3,
    afterHoursWindow: 'Callback by 8:00 AM ET',
    barAdmissions: [
      'State Bar of Georgia (#118402)',
      'U.S. Court of Appeals — 11th Circuit',
    ],
    representativeResults: [
      '$5.2M jury verdict — wrongful death on I-285 caused by uninspected trailer brakes',
      '$2.35M settlement — fatigued overnight regional carrier lane departure',
    ],
    memberships: [
      'Georgia Trial Lawyers Association',
      'AAJ Interstate Trucking Litigation Group',
    ],
    specialties: [
      'Wrongful Death',
      'FMCSA / ELD Violations',
      '18-Wheeler & Highway Crashes',
    ],
    languages: ['English', 'Spanish'],
    verifiedSummary:
      'Two decades litigating catastrophic commercial trucking cases on Georgia interstates, with an in-house accident reconstructionist network.',
    clientNote: {
      quote:
        'Clear, steady communication from day one. We always knew what was happening with the investigation and never felt like a case number.',
      author: 'Derrick W.',
      caseContext: 'I-285 multi-truck collision, Atlanta',
    },
    officeAddress: '191 Peachtree St NE, Suite 3200, Atlanta, GA',
    directLine: '+1 (404) 555-0129',
  },
  {
    id: 'sarah-keller',
    name: 'Sarah Keller',
    credentials: 'J.D.',
    firm: 'Keller & Whitmore PLLC',
    initials: 'SK',
    accentHue: '#334155',
    city: 'Nashville',
    region: 'TN',
    country: 'US',
    corridor: 'I-40 / I-65 / I-24 Freight Triangle',
    crossBorder: false,
    yearsExperience: 16,
    responseMinutes: 3,
    afterHoursWindow: 'Callback by 8:00 AM CT',
    barAdmissions: [
      'Tennessee Board of Professional Responsibility (#029418)',
      'Kentucky Bar Association',
    ],
    representativeResults: [
      '$2.9M settlement — I-40 commercial rear-end crash with spinal surgery',
      '$1.2M recovery — improper flatbed load securement on I-65',
    ],
    memberships: [
      'Tennessee Trial Lawyers Association',
      'Academy of Truck Accident Attorneys (ATAA)',
    ],
    specialties: [
      '18-Wheeler & Highway Crashes',
      'Underride & Cargo Shift',
      'Wrongful Death',
    ],
    languages: ['English'],
    verifiedSummary:
      'Represents families across Middle Tennessee and Kentucky in interstate tractor-trailer collisions, navigating Tennessee’s strict 1-year filing deadline.',
    clientNote: {
      quote:
        'Tennessee only gives you one year to file—Sarah immediately flagged that deadline and preserved the driver dispatch logs before they rolled over.',
      author: 'Jennifer L.',
      caseContext: 'I-40 semi-truck crash, Nashville',
    },
    officeAddress: '401 Commerce St, Suite 1100, Nashville, TN',
    directLine: '+1 (615) 555-0185',
  },
  {
    id: 'tariq-mansour',
    name: 'Tariq Mansour',
    credentials: 'LL.B.',
    firm: 'Mansour Transport Injury Law',
    initials: 'TM',
    accentHue: '#1D4E4F',
    city: 'Mississauga',
    region: 'ON',
    country: 'CA',
    corridor: 'Hwy 401 / 407 / Peel Logistics Hub',
    crossBorder: true,
    yearsExperience: 12,
    responseMinutes: 2,
    afterHoursWindow: 'Callback by 8:00 AM ET',
    barAdmissions: ['Law Society of Ontario (LSO #61904M)'],
    representativeResults: [
      '$2.2M settlement — Hwy 401 nighttime commercial lane-change collision',
      '$1.35M recovery — warehouse-corridor box truck & pedestrian severe injury',
    ],
    memberships: [
      'Ontario Trial Lawyers Association (OTLA)',
      'Peel Law Association',
    ],
    specialties: [
      '18-Wheeler & Highway Crashes',
      'Cross-Border Freight',
      'Underride & Cargo Shift',
    ],
    languages: ['English', 'Arabic', 'Punjabi (staff)'],
    verifiedSummary:
      'Located in the heart of the Peel/Pearson trucking logistics hub, handling catastrophic injury, CVOR safety-record audits, and SABS catastrophic impairment applications.',
    clientNote: {
      quote:
        'They pulled the carrier’s Ontario CVOR safety history the same week and coordinated directly with our rehab clinic.',
      author: 'Harpreet G.',
      caseContext: 'Hwy 401 / Dixie Rd transport crash, Mississauga',
    },
    officeAddress: '77 City Centre Drive, Suite 501, Mississauga, ON',
    directLine: '+1 (905) 555-0117',
  },
  {
    id: 'james-holloway',
    name: 'James Holloway',
    credentials: 'J.D., Board Certified',
    firm: 'Holloway & Patel Trucking Law',
    initials: 'JH',
    accentHue: '#264653',
    city: 'Dallas',
    region: 'TX',
    country: 'US',
    corridor: 'I-20 / I-35E / I-45 DFW Corridor',
    crossBorder: false,
    yearsExperience: 24,
    responseMinutes: 3,
    afterHoursWindow: 'Callback by 8:00 AM CT',
    barAdmissions: [
      'State Bar of Texas (#00798412)',
      'Oklahoma Bar Association',
    ],
    representativeResults: [
      '$6.1M settlement — I-20 double-trailer rollover wrongful death action',
      '$2.8M verdict — negligent dispatch & falsified paper/ELD logs',
    ],
    memberships: [
      'Texas Board of Legal Specialization — Personal Injury Trial Law',
      'ATAA Regents Council',
    ],
    specialties: [
      'Wrongful Death',
      'FMCSA / ELD Violations',
      '18-Wheeler & Highway Crashes',
    ],
    languages: ['English', 'Spanish'],
    verifiedSummary:
      'Handles high-complexity multi-defendant trucking litigation across North Texas and Oklahoma, including freight broker and shipper liability.',
    clientNote: {
      quote:
        'Zero sales pressure. He reviewed the police report before our call and gave us a direct, honest picture of what proof mattered.',
      author: 'Robert T.',
      caseContext: 'I-20 commercial rig collision, Dallas',
    },
    officeAddress: '2100 Ross Ave, Suite 2600, Dallas, TX',
    directLine: '+1 (214) 555-0141',
  },
  {
    id: 'claire-beaumont',
    name: 'Claire Beaumont',
    credentials: 'LL.L., Avocate',
    firm: 'Beaumont & Lavoie Avocats',
    initials: 'CB',
    accentHue: '#4A3F55',
    city: 'Montreal',
    region: 'QC',
    country: 'CA',
    corridor: 'Autoroute 20 / 40 & NY/VT Cross-Border',
    crossBorder: true,
    yearsExperience: 13,
    responseMinutes: 4,
    afterHoursWindow: 'Callback by 8:00 AM ET',
    barAdmissions: [
      'Barreau du Québec',
      'Law Society of Ontario (Inter-Jurisdictional Permit)',
    ],
    representativeResults: [
      '$1.8M cross-border tort recovery — Quebec resident struck by commercial semi in NY',
      'Full SAAQ permanent impairment & income replacement appeal victory',
    ],
    memberships: [
      'Barreau de Montréal',
      'Association des avocats de la défense et victimes de la route',
    ],
    specialties: [
      'Cross-Border Freight',
      '18-Wheeler & Highway Crashes',
      'FMCSA / ELD Violations',
    ],
    languages: ['French', 'English'],
    verifiedSummary:
      'Advises Quebec and cross-border motorists injured in commercial truck collisions outside Quebec (Ontario, New York, Vermont) where out-of-province tort recovery applies alongside SAAQ benefits.',
    clientNote: {
      quote:
        'Bilingual, patient, and immediately clear about how SAAQ interacts with an Ontario/US trucking insurer.',
      author: 'Mathieu B.',
      caseContext: 'Cross-border freight crash, Montreal / A-40',
    },
    officeAddress: '1000 Rue De La Gauchetière O, Suite 2400, Montréal, QC',
    directLine: '+1 (514) 555-0156',
  },
  {
    id: 'monica-reyes',
    name: 'Monica Reyes',
    credentials: 'J.D.',
    firm: 'Gulf Coast Freight Litigation',
    initials: 'MR',
    accentHue: '#0F4C5C',
    city: 'Houston',
    region: 'TX',
    country: 'US',
    corridor: 'I-10 / Port of Houston Hazmat & Tanker',
    crossBorder: true,
    yearsExperience: 18,
    responseMinutes: 3,
    afterHoursWindow: 'Callback by 8:00 AM CT',
    barAdmissions: [
      'State Bar of Texas (#24064118)',
      'Louisiana State Bar Association',
    ],
    representativeResults: [
      '$4.1M settlement — I-10 tanker trailer underride & fuel-spill injuries',
      '$1.95M recovery — port chassis mechanical failure & maintenance contractor fault',
    ],
    memberships: [
      'Houston Trial Lawyers Association',
      'Academy of Truck Accident Attorneys (ATAA)',
    ],
    specialties: [
      'Underride & Cargo Shift',
      'FMCSA / ELD Violations',
      'Wrongful Death',
    ],
    languages: ['English', 'Spanish'],
    verifiedSummary:
      'Focuses on tanker, hazmat, and port-drayage crashes along the I-10 Gulf Coast corridor, preserving maintenance logs and third-party chassis inspection records.',
    clientNote: {
      quote:
        'Monica had an investigator photograph the trailer chassis within 48 hours before the shipping company repaired it.',
      author: 'Angela M.',
      caseContext: 'I-10 port truck crash, Houston',
    },
    officeAddress: '1200 Smith St, Suite 1600, Houston, TX',
    directLine: '+1 (713) 555-0133',
  },
];

export const FAQS: FAQItem[] = [
  {
    id: 'first-24-hours',
    question: 'What matters most in the first 24–72 hours after a commercial truck crash?',
    summary:
      'Medical stability comes first. Right after that, preserving electronic truck data is the single most time-sensitive step.',
    bullets: [
      'Seek medical evaluation even if symptoms feel delayed—adrenaline masks spinal and head injuries.',
      'Keep the police report number, carrier USDOT / CVOR number (printed on the cab door), and any witness contacts.',
      'Decline recorded statements to the trucking company’s insurer until counsel reviews the facts.',
      'A trucking attorney can issue a formal spoliation/preservation letter to lock down ELD logs, dashcam video, and ECM black-box data before automatic overwrite cycles.',
    ],
  },
  {
    id: 'cross-border-jurisdiction',
    question: 'How do cross-border (US & Canada) trucking crashes work?',
    summary:
      'Commercial freight frequently crosses provincial and state lines, which changes which insurance rules and filing deadlines apply.',
    bullets: [
      'In Canada, provincial benefit systems (such as Ontario’s SABS or Quebec’s SAAQ) often run alongside a tort lawsuit against an at-fault US or Canadian carrier.',
      'In the United States, federal FMCSA safety rules apply nationwide, while negligence thresholds and filing deadlines vary by state.',
      'Dual-licensed or corridor-experienced counsel ensures you do not forfeit rights in one jurisdiction while filing in another.',
    ],
  },
  {
    id: 'fees-and-costs',
    question: 'Is there any upfront fee for a case review or representation?',
    summary:
      'Case reviews requested through this directory are free and confidential, and listed trial firms work on contingency.',
    bullets: [
      'No upfront retainer or hourly billing to evaluate whether you have a viable commercial trucking claim.',
      'Contingency fee agreements mean legal fees are only collected if compensation is recovered; specific percentages and disbursement terms are always disclosed in writing before you sign.',
      'Submitting a case review request never obligates you to hire any firm.',
    ],
  },
  {
    id: 'filing-deadlines',
    question: 'How long do I have to file a truck accident claim?',
    summary:
      'Statutes of limitations vary sharply by state and province—and critical carrier records disappear much sooner.',
    bullets: [
      'Some U.S. states (such as Tennessee and Louisiana) allow as little as 1 year to file a personal injury lawsuit.',
      'Most Canadian provinces (including Ontario and British Columbia) and states like Texas allow 2 years, with shorter notice windows if a municipality or government road authority is involved.',
      'Driver hours-of-service ELD records only have to be retained for 6 months under federal rules unless formally preserved.',
    ],
    note: 'This is general information, not legal advice. Confirm exact deadlines with a licensed lawyer in the crash jurisdiction.',
  },
  {
    id: 'multiple-liable-parties',
    question: 'Who can be held responsible beyond the truck driver?',
    summary:
      'Commercial trucking collisions rarely involve a single party; thorough investigations check the full freight chain.',
    bullets: [
      'Motor carrier (negligent hiring, dispatch pressure, hours-of-service violations, poor maintenance).',
      'Shipper or third-party cargo loader (overweight or improperly secured freight causing rollovers or cargo shift).',
      'Maintenance contractor or parts manufacturer (defective brakes, tires, or underride guards).',
      'Freight broker (selecting a carrier with documented out-of-service safety violations).',
    ],
  },
];

export const VLAH_PROOF_METRICS: ProofMetric[] = [
  {
    id: 'lcp',
    label: 'Largest Contentful Paint (LCP)',
    before: '3.8s',
    after: '1.7s',
    delta: '−55%',
    detail: '100/100 Desktop · 96/100 Mobile PageSpeed',
  },
  {
    id: 'inp',
    label: 'Interaction to Next Paint (INP)',
    before: '320ms',
    after: '180ms',
    delta: '−44%',
    detail: 'Passes <200ms Core Web Vitals threshold',
  },
  {
    id: 'cls',
    label: 'Cumulative Layout Shift (CLS)',
    before: '0.18',
    after: '0.04',
    delta: '−78%',
    detail: 'Locked hero geometry & zero ad-banner jumps',
  },
  {
    id: 'completion',
    label: 'Intake Form Completion',
    before: '33%',
    after: '47%',
    delta: '+14 pts',
    detail: '8 generic fields → 3 context-carrying fields',
  },
  {
    id: 'latency',
    label: 'Submit → First Touch Routing',
    before: '16 min',
    after: '3 min',
    delta: '−81%',
    detail: 'p90 dropped from 24 min to 8 min',
  },
  {
    id: 'traffic',
    label: 'Organic Search Traffic',
    before: 'Baseline',
    after: '+350%',
    delta: '3 months',
    detail: 'Clean semantic city/corridor landing architecture',
  },
];
