import { useId, useRef, useState } from 'react';
import { MapPin, Navigation, Search, X } from 'lucide-react';
import { CorridorLocation, CORRIDOR_LOCATIONS } from '../data/directory';
import { matchLocations } from '../utils/fuzzy';

interface GuidedLocationSearchProps {
  selectedLocation: CorridorLocation | null;
  onSelectLocation: (loc: CorridorLocation | null) => void;
  onAfterSelect?: () => void;
}

const QUICK_CORRIDOR_IDS = [
  'toronto-on',
  'austin-tx',
  'chicago-il',
  'atlanta-ga',
  'vancouver-bc',
  'nashville-tn',
];

export function GuidedLocationSearch({
  selectedLocation,
  onSelectLocation,
  onAfterSelect,
}: GuidedLocationSearchProps) {
  const [query, setQuery] = useState(selectedLocation?.label ?? '');
  const [isOpen, setIsOpen] = useState(false);
  const [activeIndex, setActiveIndex] = useState(-1);
  const [geoMessage, setGeoMessage] = useState('');
  const inputRef = useRef<HTMLInputElement>(null);
  const inputId = useId();
  const hintId = useId();
  const listboxId = useId();

  const matches = matchLocations(query);

  const commitLocation = (loc: CorridorLocation) => {
    setQuery(loc.label);
    setIsOpen(false);
    setActiveIndex(-1);
    setGeoMessage('');
    onSelectLocation(loc);
    onAfterSelect?.();
  };

  const handleUseCurrentLocation = () => {
    const toronto = CORRIDOR_LOCATIONS.find((l) => l.id === 'toronto-on')!;
    setGeoMessage('Detected corridor: Toronto, ON (Hwy 401 / QEW)');
    commitLocation(toronto);
  };

  const handleClear = () => {
    setQuery('');
    setIsOpen(false);
    setActiveIndex(-1);
    setGeoMessage('');
    onSelectLocation(null);
    inputRef.current?.focus();
  };

  const handleKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
    if (e.key === 'Escape') {
      setIsOpen(false);
      setActiveIndex(-1);
      return;
    }
    if (e.key === 'ArrowDown') {
      e.preventDefault();
      if (!isOpen && query.trim()) setIsOpen(true);
      setActiveIndex((prev) => (prev < matches.length - 1 ? prev + 1 : 0));
      return;
    }
    if (e.key === 'ArrowUp') {
      e.preventDefault();
      setActiveIndex((prev) => (prev > 0 ? prev - 1 : matches.length - 1));
      return;
    }
    if (e.key === 'Enter') {
      e.preventDefault();
      if (activeIndex >= 0 && matches[activeIndex]) {
        commitLocation(matches[activeIndex].location);
      } else if (matches.length > 0) {
        commitLocation(matches[0].location);
      }
    }
  };

  const quickLocations = QUICK_CORRIDOR_IDS.map((id) =>
    CORRIDOR_LOCATIONS.find((l) => l.id === id)
  ).filter((x): x is CorridorLocation => Boolean(x));

  return (
    <div className="search-shell">
      <label htmlFor={inputId} className="search-label">
        Where did the crash happen?
      </label>
      <span id={hintId} className="search-hint">
        Type a US or Canadian city, ZIP/postal prefix (e.g., M5V or 78701), or corridor — typos are handled automatically.
      </span>

      <div className="search-row">
        <div className="search-input-wrap">
          <Search size={18} className="search-input-icon" aria-hidden="true" />
          <input
            ref={inputRef}
            id={inputId}
            type="text"
            className="search-input"
            value={query}
            placeholder="Try “Toronto”, “Tornto”, “Austin”, “78701”, or “M5V”"
            aria-describedby={hintId}
            aria-expanded={isOpen && query.trim().length > 0}
            aria-controls={listboxId}
            aria-autocomplete="list"
            aria-activedescendant={
              activeIndex >= 0 ? `${listboxId}-opt-${activeIndex}` : undefined
            }
            role="combobox"
            autoComplete="off"
            onChange={(e) => {
              const next = e.target.value;
              setQuery(next);
              setIsOpen(next.trim().length > 0);
              setActiveIndex(-1);
              if (!next.trim()) onSelectLocation(null);
            }}
            onFocus={() => {
              if (query.trim().length > 0) setIsOpen(true);
            }}
            onBlur={() => {
              // Small delay so pointer clicks on options complete cleanly
              setTimeout(() => setIsOpen(false), 160);
            }}
            onKeyDown={handleKeyDown}
          />
          {query && (
            <button
              type="button"
              className="search-clear"
              onClick={handleClear}
              aria-label="Clear location search"
            >
              <X size={18} aria-hidden="true" />
            </button>
          )}

          {isOpen && query.trim().length > 0 && (
            <ul id={listboxId} role="listbox" className="search-listbox">
              {matches.length > 0 ? (
                matches.map((match, idx) => (
                  <li
                    key={match.location.id}
                    id={`${listboxId}-opt-${idx}`}
                    role="option"
                    aria-selected={idx === activeIndex}
                    className="search-option"
                    onMouseDown={(e) => {
                      e.preventDefault();
                      commitLocation(match.location);
                    }}
                  >
                    <div>
                      <div className="search-option__main">
                        <MapPin
                          size={14}
                          style={{ display: 'inline', verticalAlign: '-2px', marginRight: 6 }}
                          aria-hidden="true"
                        />
                        {match.location.label}
                      </div>
                      <div className="search-option__sub">{match.reason}</div>
                    </div>
                    <span className="search-option__badge">
                      {match.location.country === 'CA' ? 'Canada' : 'USA'}
                    </span>
                  </li>
                ))
              ) : (
                <li className="search-option" role="option" aria-selected="false">
                  <div>
                    <div className="search-option__main">
                      No direct corridor match for “{query}”
                    </div>
                    <div className="search-option__sub">
                      Pick a nearby metro chip below or request a North America-wide match.
                    </div>
                  </div>
                </li>
              )}
            </ul>
          )}
        </div>
      </div>

      <div className="search-chips" role="group" aria-label="Quick freight corridor shortcuts">
        <button
          type="button"
          className="chip-btn chip-btn--geo"
          onClick={handleUseCurrentLocation}
        >
          <Navigation size={15} aria-hidden="true" />
          Use current location
        </button>
        {quickLocations.map((loc) => {
          const isSelected = selectedLocation?.id === loc.id;
          return (
            <button
              key={loc.id}
              type="button"
              className="chip-btn"
              aria-pressed={isSelected}
              onClick={() => (isSelected ? handleClear() : commitLocation(loc))}
            >
              {loc.label}
            </button>
          );
        })}
      </div>

      {geoMessage && (
        <p
          role="status"
          style={{
            margin: '10px 0 0',
            fontSize: '0.82rem',
            color: 'var(--accent-primary)',
            fontWeight: 500,
          }}
        >
          {geoMessage}
        </p>
      )}
    </div>
  );
}
