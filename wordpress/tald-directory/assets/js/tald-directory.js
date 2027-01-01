(function () {
  'use strict';

  const cfg = window.TALD_CONFIG || {
    restUrl: '/wp-json/tald/v1/intake',
    isAfterHours: false,
    gtmEvent: 'tald_case_review_submit',
    locations: [],
    attorneys: {},
    reviewsUrl: '/truck-accident-lawyers-reviews/',
  };

  const state = {
    selectedLocation: null,
    countryFilter: 'ALL',
    intakeAttorney: null,
    intakeAttorneyId: null,
    intakeJurisdiction: null,
    activeIndex: -1,
    matches: [],
  };

  const root = document.querySelector('.tald-root');
  if (root && root.dataset.taldDefaultLocation) {
    state.intakeJurisdiction = root.dataset.taldDefaultLocation;
  }

  /* ---------------------------------------------------------
     Fuzzy Location & Corridor Search (Levenshtein + ZIP/Alias)
     --------------------------------------------------------- */
  function levenshtein(a, b) {
    const m = a.length;
    const n = b.length;
    if (m === 0) return n;
    if (n === 0) return m;
    const dp = Array.from({ length: n + 1 }, (_, i) => i);
    for (let i = 1; i <= m; i++) {
      let prev = dp[0];
      dp[0] = i;
      for (let j = 1; j <= n; j++) {
        const tmp = dp[j];
        const cost = a[i - 1] === b[j - 1] ? 0 : 1;
        dp[j] = Math.min(dp[j] + 1, dp[j - 1] + 1, prev + cost);
        prev = tmp;
      }
    }
    return dp[n];
  }

  function matchLocations(raw) {
    const q = (raw || '').trim().toLowerCase();
    if (!q) return [];
    const compact = q.replace(/\s+/g, '');
    const results = [];

    for (const loc of cfg.locations || []) {
      const label = (loc.label || '').toLowerCase();
      const city = (loc.city || '').toLowerCase();
      const region = (loc.region || '').toLowerCase();
      const corridor = (loc.corridor || '').toLowerCase();

      if (city.startsWith(q) || label.startsWith(q)) {
        results.push({ location: loc, reason: loc.corridor, score: 100 });
        continue;
      }

      const postalHit = (loc.postalPrefixes || []).find(
        (p) => compact.startsWith(p.toLowerCase()) || p.toLowerCase().startsWith(compact)
      );
      if (postalHit && compact.length >= 2) {
        results.push({ location: loc, reason: `ZIP/Postal (${postalHit}*) · ${loc.corridor}`, score: 95 });
        continue;
      }

      const aliasHit = (loc.aliases || []).some((a) => a.includes(q) || q.includes(a));
      if (label.includes(q) || region === q || corridor.includes(q) || aliasHit) {
        results.push({ location: loc, reason: loc.corridor, score: 85 });
        continue;
      }

      if (q.length >= 3) {
        const d1 = levenshtein(q, city.slice(0, Math.min(city.length, q.length + 1)));
        const d2 = levenshtein(q, city);
        const best = Math.min(d1, d2);
        if (best <= 2) {
          results.push({
            location: loc,
            reason: `Did you mean ${loc.label}? · ${loc.corridor}`,
            score: 70 - best * 10,
          });
        }
      }
    }

    return results.sort((a, b) => b.score - a.score).slice(0, 6);
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  /* ---------------------------------------------------------
     Combobox Wiring
     --------------------------------------------------------- */
  const searchInput = document.getElementById('tald-location-input');
  const listbox = document.getElementById('tald-location-listbox');
  const clearBtn = document.querySelector('[data-tald-search-clear]');
  const quickBtns = Array.from(document.querySelectorAll('[data-tald-quick-loc]'));
  const locBanner = document.querySelector('[data-tald-location-banner]');
  const locBannerText = document.querySelector('[data-tald-location-banner-text]');
  const clearLocBtn = document.querySelector('[data-tald-clear-location]');
  const geoBtn = document.querySelector('[data-tald-geo-btn]');
  const geoStatus = document.querySelector('[data-tald-geo-status]');
  const countryBtns = Array.from(document.querySelectorAll('[data-tald-country-btn]'));
  const emptyFilterEl = document.querySelector('[data-tald-empty-filter]');
  const resetFiltersBtn = document.querySelector('[data-tald-reset-filters]');

  function haversineKm(lat1, lng1, lat2, lng2) {
    const toRad = (d) => (d * Math.PI) / 180;
    const R = 6371;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const a =
      Math.sin(dLat / 2) * Math.sin(dLat / 2) +
      Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
    return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  }

  function setGeoStatus(msg) {
    if (!geoStatus) return;
    if (!msg) {
      geoStatus.textContent = '';
      geoStatus.hidden = true;
    } else {
      geoStatus.textContent = msg;
      geoStatus.hidden = false;
    }
  }

  function syncUrlParams() {
    if (!root || root.dataset.taldContext !== 'home') return;
    try {
      const params = new URLSearchParams(window.location.search);
      if (state.selectedLocation) {
        params.set('city', state.selectedLocation.id);
      } else {
        params.delete('city');
      }
      if (state.countryFilter && state.countryFilter !== 'ALL') {
        params.set('country', state.countryFilter);
      } else {
        params.delete('country');
      }
      const qs = params.toString();
      const nextUrl = qs ? `${window.location.pathname}?${qs}` : window.location.pathname;
      window.history.replaceState(null, '', nextUrl);
    } catch (_) {
      // Ignore history API restrictions
    }
  }

  function closeListbox() {
    if (!listbox || !searchInput) return;
    listbox.hidden = true;
    searchInput.setAttribute('aria-expanded', 'false');
    searchInput.removeAttribute('aria-activedescendant');
    state.activeIndex = -1;
  }

  function renderListbox() {
    if (!listbox || !searchInput) return;
    const q = searchInput.value.trim();
    if (!q) {
      closeListbox();
      return;
    }

    state.matches = matchLocations(q);
    if (state.matches.length === 0) {
      listbox.innerHTML = `
        <li class="tald-search-option" role="option" aria-selected="false" data-tald-custom-query="${escapeHtml(q)}">
          <div>
            <div class="tald-search-option__main">Request case review for “${escapeHtml(q)}”</div>
            <div class="tald-search-option__sub">We route commercial trucking claims across US &amp; North American corridors.</div>
          </div>
          <span class="tald-search-option__badge">Direct Match</span>
        </li>`;
    } else {
      listbox.innerHTML = state.matches
        .map((m, idx) => {
          const badgeClass = m.location.hasLivePage
            ? 'tald-search-option__badge tald-search-option__badge--live'
            : 'tald-search-option__badge';
          const badgeText = m.location.hasLivePage
            ? 'Directory Live'
            : m.location.country === 'CA'
              ? 'Canada Intake'
              : `${m.location.region} Intake`;
          return `
            <li id="tald-opt-${idx}" role="option" aria-selected="${idx === state.activeIndex ? 'true' : 'false'}" class="tald-search-option" data-tald-opt-index="${idx}">
              <div>
                <div class="tald-search-option__main">${escapeHtml(m.location.label)}</div>
                <div class="tald-search-option__sub">${escapeHtml(m.reason)}</div>
              </div>
              <span class="${badgeClass}">${escapeHtml(badgeText)}</span>
            </li>`;
        })
        .join('');
    }

    listbox.hidden = false;
    searchInput.setAttribute('aria-expanded', 'true');
  }

  function selectLocation(loc, options = {}) {
    state.selectedLocation = loc;
    if (loc) {
      state.countryFilter = 'ALL';
      countryBtns.forEach((b) => {
        b.setAttribute('aria-pressed', b.dataset.taldCountryBtn === 'ALL' ? 'true' : 'false');
      });
    }
    state.intakeJurisdiction = loc ? loc.label : (root?.dataset.taldDefaultLocation || null);

    if (searchInput) {
      searchInput.value = loc ? loc.label : '';
    }
    if (clearBtn) {
      clearBtn.hidden = !loc;
    }
    quickBtns.forEach((btn) => {
      btn.setAttribute('aria-pressed', loc && btn.dataset.taldQuickLoc === loc.id ? 'true' : 'false');
    });

    closeListbox();
    updateLocationBanner();
    applyDirectoryFilters();
    syncUrlParams();

    if (loc && !options.skipScroll) {
      const dirEl = document.getElementById('directory');
      if (dirEl) {
        dirEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  }

  function updateLocationBanner() {
    if (!locBanner || !locBannerText) return;
    const loc = state.selectedLocation;
    if (!loc) {
      locBanner.hidden = true;
      return;
    }

    const liveLink = loc.hasLivePage && loc.url
      ? ` <a href="${escapeHtml(loc.url)}">Open dedicated ${escapeHtml(loc.city)} directory →</a>`
      : ` Direct ${escapeHtml(loc.region)} corridor intake routing is active—your jurisdiction pre-fills automatically.`;

    locBannerText.innerHTML = `<strong>Active corridor:</strong> ${escapeHtml(loc.label)} (${escapeHtml(loc.corridor)}).${liveLink}`;
    locBanner.hidden = false;
  }

  if (searchInput && listbox) {
    searchInput.addEventListener('input', () => {
      const val = searchInput.value;
      if (clearBtn) clearBtn.hidden = !val;
      if (!val.trim()) {
        state.selectedLocation = null;
        state.intakeJurisdiction = root?.dataset.taldDefaultLocation || null;
        updateLocationBanner();
        applyDirectoryFilters();
        closeListbox();
        return;
      }
      state.activeIndex = -1;
      renderListbox();
    });

    searchInput.addEventListener('focus', () => {
      if (searchInput.value.trim()) renderListbox();
    });

    searchInput.addEventListener('blur', () => {
      setTimeout(closeListbox, 160);
    });

    searchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeListbox();
        return;
      }
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (listbox.hidden && searchInput.value.trim()) renderListbox();
        if (state.matches.length) {
          state.activeIndex = (state.activeIndex + 1) % state.matches.length;
          renderListbox();
          searchInput.setAttribute('aria-activedescendant', `tald-opt-${state.activeIndex}`);
        }
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        if (state.matches.length) {
          state.activeIndex = state.activeIndex <= 0 ? state.matches.length - 1 : state.activeIndex - 1;
          renderListbox();
          searchInput.setAttribute('aria-activedescendant', `tald-opt-${state.activeIndex}`);
        }
      } else if (e.key === 'Enter') {
        e.preventDefault();
        const chosen = state.activeIndex >= 0 ? state.matches[state.activeIndex] : state.matches[0];
        if (chosen) {
          selectLocation(chosen.location);
        } else if (searchInput.value.trim()) {
          openIntakeDialog(null, searchInput.value.trim());
        }
      }
    });

    listbox.addEventListener('mousedown', (e) => {
      const item = e.target.closest('li[role="option"]');
      if (!item) return;
      e.preventDefault();
      if (item.dataset.taldOptIndex !== undefined) {
        const match = state.matches[Number(item.dataset.taldOptIndex)];
        if (match) selectLocation(match.location);
      } else if (item.dataset.taldCustomQuery) {
        closeListbox();
        openIntakeDialog(null, item.dataset.taldCustomQuery);
      }
    });
  }

  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      selectLocation(null);
      if (searchInput) searchInput.focus();
    });
  }

  if (clearLocBtn) {
    clearLocBtn.addEventListener('click', () => selectLocation(null));
  }

  if (geoBtn) {
    geoBtn.addEventListener('click', () => {
      if (!navigator.geolocation) {
        setGeoStatus('Location detection is unavailable in this browser—type your city, ZIP/postal code, or highway above.');
        return;
      }
      setGeoStatus('Detecting nearest active freight corridor…');
      geoBtn.disabled = true;
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          geoBtn.disabled = false;
          const { latitude, longitude } = pos.coords;
          const withCoords = (cfg.locations || []).filter(
            (l) => typeof l.lat === 'number' && typeof l.lng === 'number' && l.hasLivePage
          );
          if (!withCoords.length) {
            setGeoStatus('Select a nearby metro chip below to filter active corridors.');
            return;
          }
          let nearest = withCoords[0];
          let minKm = Infinity;
          for (const loc of withCoords) {
            const d = haversineKm(latitude, longitude, loc.lat, loc.lng);
            if (d < minKm) {
              minKm = d;
              nearest = loc;
            }
          }
          setGeoStatus(`Nearest active corridor: ${nearest.label} (${nearest.corridor})`);
          selectLocation(nearest);
        },
        () => {
          geoBtn.disabled = false;
          setGeoStatus('Location permission was declined—type any US or Canadian city, ZIP/postal prefix, or interstate above.');
        },
        { enableHighAccuracy: false, timeout: 7000, maximumAge: 300000 }
      );
    });
  }

  countryBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const code = btn.dataset.taldCountryBtn || 'ALL';
      state.countryFilter = code;
      countryBtns.forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
      if (state.selectedLocation && code !== 'ALL' && state.selectedLocation.country !== code) {
        state.selectedLocation = null;
        if (searchInput) searchInput.value = '';
        if (clearBtn) clearBtn.hidden = true;
        quickBtns.forEach((b) => b.setAttribute('aria-pressed', 'false'));
        updateLocationBanner();
      }
      if (citySelect) citySelect.value = 'ALL';
      applyDirectoryFilters();
      syncUrlParams();
    });
  });

  if (resetFiltersBtn) {
    resetFiltersBtn.addEventListener('click', () => {
      state.countryFilter = 'ALL';
      countryBtns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.taldCountryBtn === 'ALL' ? 'true' : 'false'));
      if (citySelect) citySelect.value = 'ALL';
      if (specSelect) specSelect.value = 'ALL';
      if (sortSelect) sortSelect.value = 'default';
      setGeoStatus('');
      selectLocation(null, { skipScroll: true });
    });
  }

  quickBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.taldQuickLoc;
      if (state.selectedLocation && state.selectedLocation.id === id) {
        selectLocation(null);
        return;
      }
      const loc = (cfg.locations || []).find((l) => l.id === id);
      if (loc) selectLocation(loc);
    });
  });

  /* ---------------------------------------------------------
     Directory Filter & Sort (City + Specialty + Corridor Sync)
     --------------------------------------------------------- */
  const grid = document.querySelector('[data-tald-attorney-grid]');
  const citySelect = document.querySelector('[data-tald-filter-city]');
  const specSelect = document.querySelector('[data-tald-filter-specialty]');
  const sortSelect = document.querySelector('[data-tald-sort]');
  const countEl = document.querySelector('[data-tald-count]');
  const dirHeading = document.querySelector('[data-tald-directory-heading]');
  const origDirHeading = dirHeading ? dirHeading.textContent : '';

  function applyDirectoryFilters() {
    if (!grid) return;
    const cards = Array.from(grid.querySelectorAll('[data-tald-card]'));
    const spec = specSelect ? specSelect.value : 'ALL';
    const sort = sortSelect ? sortSelect.value : 'default';

    // Determine effective city filter: explicit dropdown OR selected combobox corridor if matching cards exist
    let activeCity = citySelect ? citySelect.value : 'ALL';
    if (state.selectedLocation) {
      const locCity = (state.selectedLocation.city || '').toLowerCase();
      const locRegion = (state.selectedLocation.region || '').toLowerCase();
      const hasExactCity = cards.some((c) => (c.dataset.city || '') === locCity);
      const hasRegion = cards.some((c) => (c.dataset.region || '') === locRegion);
      if (hasExactCity) {
        activeCity = locCity;
        if (citySelect && Array.from(citySelect.options).some((o) => o.value === locCity)) {
          citySelect.value = locCity;
        }
      } else if (hasRegion) {
        activeCity = `region:${locRegion}`;
        if (citySelect) citySelect.value = 'ALL';
      } else {
        activeCity = 'ALL';
        if (citySelect) citySelect.value = 'ALL';
      }
    }

    let visibleCount = 0;
    cards.forEach((card) => {
      let show = true;
      if (state.countryFilter && state.countryFilter !== 'ALL') {
        if ((card.dataset.country || '') !== state.countryFilter) show = false;
      }
      if (show && activeCity.startsWith('region:')) {
        if ((card.dataset.region || '') !== activeCity.slice(7)) show = false;
      } else if (show && activeCity !== 'ALL') {
        if ((card.dataset.city || '') !== activeCity) show = false;
      }
      if (show && spec !== 'ALL') {
        const cardSpecs = (card.dataset.specialties || '').split('|');
        if (!cardSpecs.includes(spec)) show = false;
      }
      card.hidden = !show;
      if (show) visibleCount += 1;
    });

    if (emptyFilterEl) {
      emptyFilterEl.hidden = visibleCount > 0;
    }

    if (sort !== 'default') {
      const sorted = [...cards].sort((a, b) => {
        if (sort === 'rating') return parseFloat(b.dataset.rating || '0') - parseFloat(a.dataset.rating || '0');
        if (sort === 'reviews') return parseInt(b.dataset.reviews || '0', 10) - parseInt(a.dataset.reviews || '0', 10);
        if (sort === 'experience') return parseInt(b.dataset.experience || '0', 10) - parseInt(a.dataset.experience || '0', 10);
        if (sort === 'cross-border') return parseInt(b.dataset.crossBorder || '0', 10) - parseInt(a.dataset.crossBorder || '0', 10);
        return 0;
      });
      sorted.forEach((c) => grid.appendChild(c));
    }

    if (dirHeading && origDirHeading) {
      if (state.selectedLocation) {
        dirHeading.textContent = `Verified trucking counsel near ${state.selectedLocation.label}`;
      } else if (citySelect && citySelect.value !== 'ALL') {
        const label = citySelect.options[citySelect.selectedIndex]?.text || '';
        dirHeading.textContent = `Verified truck accident lawyers in ${label}`;
      } else if (state.countryFilter === 'CA') {
        dirHeading.textContent = 'Verified Canadian & cross-border trucking counsel';
      } else if (state.countryFilter === 'US') {
        dirHeading.textContent = 'Verified US commercial trucking counsel';
      } else {
        dirHeading.textContent = origDirHeading;
      }
    }

    if (countEl) {
      countEl.textContent = `Showing ${visibleCount} of ${cards.length} verified ${cards.length === 1 ? 'firm' : 'firms'}`;
    }
  }

  if (citySelect) {
    citySelect.addEventListener('change', () => {
      state.selectedLocation = null;
      if (searchInput) searchInput.value = '';
      if (clearBtn) clearBtn.hidden = true;
      quickBtns.forEach((b) => b.setAttribute('aria-pressed', 'false'));
      updateLocationBanner();
      applyDirectoryFilters();
    });
  }

  document.querySelectorAll('[data-tald-filter-city-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const c = btn.dataset.taldFilterCityBtn || 'ALL';
      if (citySelect && Array.from(citySelect.options).some((o) => o.value === c)) {
        citySelect.value = c;
        state.selectedLocation = null;
        applyDirectoryFilters();
        document.getElementById('directory')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  if (specSelect) specSelect.addEventListener('change', applyDirectoryFilters);
  if (sortSelect) sortSelect.addEventListener('change', applyDirectoryFilters);

  // Hydrate initial ?city=... and ?country=... URL params on homepage
  if (root && root.dataset.taldContext === 'home') {
    const initParams = new URLSearchParams(window.location.search);
    const initCountry = (initParams.get('country') || '').toUpperCase();
    if (initCountry === 'US' || initCountry === 'CA') {
      state.countryFilter = initCountry;
      countryBtns.forEach((b) =>
        b.setAttribute('aria-pressed', b.dataset.taldCountryBtn === initCountry ? 'true' : 'false')
      );
      applyDirectoryFilters();
    }
    const initCity = (initParams.get('city') || '').trim().toLowerCase();
    if (initCity) {
      const foundLoc = (cfg.locations || []).find(
        (l) => l.id.toLowerCase() === initCity || l.city.toLowerCase() === initCity
      );
      if (foundLoc) {
        selectLocation(foundLoc, { skipScroll: true });
      }
    }
  }

  /* ---------------------------------------------------------
     Native <dialog> Light-Dismiss Progressive Enhancement
     --------------------------------------------------------- */
  function wireDialog(dialog) {
    if (!dialog) return;
    const supportsClosedBy = 'closedBy' in HTMLDialogElement.prototype;
    let pressedOutside = false;

    const isOutside = (e) => {
      const r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };

    dialog.addEventListener('pointerdown', (e) => {
      if (!supportsClosedBy) pressedOutside = isOutside(e);
    });

    dialog.addEventListener('pointerup', (e) => {
      if (!supportsClosedBy && pressedOutside && isOutside(e)) {
        dialog.close();
      }
      pressedOutside = false;
    });

    dialog.querySelectorAll('[data-tald-close-dialog]').forEach((btn) => {
      btn.addEventListener('click', () => dialog.close());
    });
  }

  /* ---------------------------------------------------------
     3-Field Contextual Intake Modal
     --------------------------------------------------------- */
  const intakeDialog = document.getElementById('tald-intake-dialog');
  const intakeForm = document.getElementById('tald-intake-form');
  const intakeSuccess = document.querySelector('[data-tald-intake-success]');
  const intakeTitle = document.querySelector('[data-tald-intake-title]');
  const intakeSubtitle = document.querySelector('[data-tald-intake-subtitle]');
  const contextBar = document.querySelector('[data-tald-context-bar]');
  const liveRegion = document.querySelector('[data-tald-live-region]');
  const nameInput = document.getElementById('tald-name');
  const phoneInput = document.getElementById('tald-phone');
  const descInput = document.getElementById('tald-desc');
  const nameErr = document.getElementById('tald-name-error');
  const phoneErr = document.getElementById('tald-phone-error');
  const serverErr = document.getElementById('tald-form-server-error');
  const submitBtn = document.querySelector('[data-tald-submit-btn]');

  wireDialog(intakeDialog);

  function renderContextChips() {
    if (!contextBar) return;
    const chips = [];
    if (state.intakeAttorney) {
      chips.push(`
        <span class="tald-context-chip">
          Counsel: ${escapeHtml(state.intakeAttorney)}
          <button type="button" data-tald-remove-attorney aria-label="Remove selected counsel">×</button>
        </span>`);
    }
    if (state.intakeJurisdiction) {
      chips.push(`
        <span class="tald-context-chip">
          Jurisdiction: ${escapeHtml(state.intakeJurisdiction)}
          <button type="button" data-tald-remove-jurisdiction aria-label="Remove selected jurisdiction">×</button>
        </span>`);
    }
    if (chips.length === 0) {
      contextBar.hidden = true;
      contextBar.innerHTML = '';
    } else {
      contextBar.innerHTML = chips.join('');
      contextBar.hidden = false;
    }
  }

  if (contextBar) {
    contextBar.addEventListener('click', (e) => {
      if (e.target.closest('[data-tald-remove-attorney]')) {
        state.intakeAttorney = null;
        state.intakeAttorneyId = null;
        renderContextChips();
      } else if (e.target.closest('[data-tald-remove-jurisdiction]')) {
        state.intakeJurisdiction = null;
        renderContextChips();
      }
    });
  }

  function openIntakeDialog(attorneyName, jurisdictionLabel, attorneyId) {
    if (!intakeDialog) return;
    if (attorneyName !== undefined) {
      state.intakeAttorney = attorneyName;
      state.intakeAttorneyId = attorneyId ? Number(attorneyId) : null;
    }
    if (jurisdictionLabel) {
      state.intakeJurisdiction = jurisdictionLabel;
    } else if (state.selectedLocation) {
      state.intakeJurisdiction = state.selectedLocation.label;
    }

    if (intakeForm) intakeForm.hidden = false;
    if (intakeSuccess) intakeSuccess.hidden = true;
    if (intakeTitle) intakeTitle.textContent = 'Request a free case review';
    if (intakeSubtitle) intakeSubtitle.textContent = 'Confidential · 3 quick fields';
    if (serverErr) {
      serverErr.hidden = true;
      serverErr.textContent = '';
    }

    renderContextChips();
    if (!intakeDialog.open) intakeDialog.showModal();
    if (nameInput) nameInput.focus();
  }

  function isValidPhone(raw) {
    const digits = String(raw || '').replace(/\D/g, '');
    return digits.length >= 10 && digits.length <= 15;
  }

  function setFieldError(input, errEl, msg) {
    if (!input || !errEl) return;
    if (msg) {
      input.classList.add('is-invalid');
      input.setAttribute('aria-invalid', 'true');
      errEl.textContent = msg;
      errEl.hidden = false;
    } else {
      input.classList.remove('is-invalid');
      input.setAttribute('aria-invalid', 'false');
      errEl.textContent = '';
      errEl.hidden = true;
    }
  }

  if (nameInput) {
    nameInput.addEventListener('blur', () => {
      const val = nameInput.value.trim();
      if (val.length > 0 && val.length < 2) {
        setFieldError(nameInput, nameErr, 'Please enter your full name (at least 2 characters).');
      } else {
        setFieldError(nameInput, nameErr, '');
      }
    });
    nameInput.addEventListener('input', () => {
      if (nameInput.value.trim().length >= 2) setFieldError(nameInput, nameErr, '');
    });
  }

  if (phoneInput) {
    phoneInput.addEventListener('blur', () => {
      const val = phoneInput.value.trim();
      if (val.length > 0 && !isValidPhone(val)) {
        const msg = 'Enter a valid 10-digit US or Canadian phone number (e.g., 615-555-0192).';
        setFieldError(phoneInput, phoneErr, msg);
        if (liveRegion) liveRegion.textContent = msg;
      } else {
        setFieldError(phoneInput, phoneErr, '');
      }
    });
    phoneInput.addEventListener('input', () => {
      if (isValidPhone(phoneInput.value)) setFieldError(phoneInput, phoneErr, '');
    });
  }

  document.querySelectorAll('[data-tald-prompt]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!descInput) return;
      const snippet = btn.dataset.taldPrompt || '';
      const cur = descInput.value.trim();
      if (!cur.toLowerCase().includes(snippet.toLowerCase())) {
        descInput.value = cur ? `${cur} · ${snippet}` : snippet;
      }
    });
  });

  if (intakeForm) {
    intakeForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (serverErr) {
        serverErr.hidden = true;
        serverErr.textContent = '';
      }

      const nameVal = nameInput ? nameInput.value.trim() : '';
      const phoneVal = phoneInput ? phoneInput.value.trim() : '';

      if (nameVal.length < 2) {
        const msg = 'Please enter your full name (at least 2 characters).';
        setFieldError(nameInput, nameErr, msg);
        if (liveRegion) liveRegion.textContent = msg;
        nameInput?.focus();
        return;
      }
      if (!isValidPhone(phoneVal)) {
        const msg = 'Enter a valid 10-digit US or Canadian phone number.';
        setFieldError(phoneInput, phoneErr, msg);
        if (liveRegion) liveRegion.textContent = msg;
        phoneInput?.focus();
        return;
      }

      const origBtnText = submitBtn ? submitBtn.textContent : 'Send review request';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending…';
      }

      const payload = {
        name: nameVal,
        phone: phoneVal,
        description: descInput ? descInput.value.trim() : '',
        email: document.getElementById('tald-email')?.value.trim() || '',
        crash_location: document.getElementById('tald-crash-loc')?.value.trim() || '',
        company_website: document.getElementById('tald-hp')?.value || '',
        jurisdiction: state.intakeJurisdiction || '',
        attorney: state.intakeAttorney || '',
        attorney_id: state.intakeAttorneyId || 0,
        source_url: window.location.href,
      };

      try {
        const res = await fetch(cfg.restUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Could not submit right now. Please try again.');
        }

        // Push clean conversion event to GTM dataLayer AND direct GA4 gtag (when Site Kit gtag is present)
        const eventName = data.gtm_event || cfg.gtmEvent;
        const eventMeta = {
          tald_ref: data.ref,
          tald_jurisdiction: payload.jurisdiction || 'unspecified',
          tald_attorney: payload.attorney || 'auto-match',
        };
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
          event: eventName,
          ...eventMeta,
        });
        if (typeof window.gtag === 'function') {
          window.gtag('event', 'generate_lead', {
            event_category: 'case_review',
            event_label: eventMeta.tald_jurisdiction,
            value: 1,
            currency: 'USD',
            ...eventMeta,
          });
          window.gtag('event', eventName, eventMeta);
        }

        if (data.redirect_url) {
          window.location.href = data.redirect_url;
          return;
        }

        intakeForm.reset();
        intakeForm.hidden = true;
        if (contextBar) contextBar.hidden = true;
        if (intakeTitle) intakeTitle.textContent = 'Case review request received';
        if (intakeSubtitle) intakeSubtitle.textContent = `Reference ${data.ref} · Confidential & zero obligation`;

        const succHeading = document.querySelector('[data-tald-success-heading]');
        const succDetail = document.querySelector('[data-tald-success-detail]');
        if (succHeading) succHeading.textContent = data.message || 'Case review request received';
        if (succDetail) {
          const target = payload.attorney
            ? `Logged for ${payload.attorney} — ${nameVal} (${phoneVal}).`
            : `Logged for verified trucking counsel${payload.jurisdiction ? ` in ${payload.jurisdiction}` : ''} — ${nameVal} (${phoneVal}).`;
          succDetail.textContent = target;
        }
        if (intakeSuccess) intakeSuccess.hidden = false;
        if (liveRegion) liveRegion.textContent = `Case review request received. Reference ${data.ref}.`;
      } catch (err) {
        if (serverErr) {
          serverErr.textContent = err.message || 'Network error. Please try again.';
          serverErr.hidden = false;
        }
        if (liveRegion) liveRegion.textContent = err.message || 'Submission failed.';
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = origBtnText;
        }
      }
    });
  }

  /* ---------------------------------------------------------
     Verified Credentials Dialog
     --------------------------------------------------------- */
  const credDialog = document.getElementById('tald-credentials-dialog');
  const credTitle = document.querySelector('[data-tald-cred-title]');
  const credSubtitle = document.querySelector('[data-tald-cred-subtitle]');
  const credBody = document.querySelector('[data-tald-cred-body]');

  wireDialog(credDialog);

  function openCredentials(attorneyId) {
    const a = cfg.attorneys && cfg.attorneys[String(attorneyId)];
    if (!a || !credDialog || !credBody) return;
    const fullLabel = a.firm ? `${a.name} — ${a.firm}` : a.name;
    const locLabel = a.region ? `${a.city}, ${a.region}` : a.city;
    const locWithCountry = a.country ? `${locLabel} (${a.country})` : locLabel;

    if (credTitle) credTitle.textContent = a.credentials ? `${a.name} · ${a.credentials}` : a.name;
    if (credSubtitle) credSubtitle.textContent = `${a.firm}${locWithCountry ? ' · ' + locWithCountry : ''}`;

    const tags = [];
    if (a.corridor) {
      tags.push(`<span class="tald-tag"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>${escapeHtml(a.corridor)}</span>`);
    }
    if (a.crossBorder) {
      tags.push(`<span class="tald-tag tald-tag--teal"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>US–Canada / Cross-Border Experience</span>`);
    }
    if (a.firmVerified) {
      tags.push(`<span class="tald-tag tald-tag--green">✓ Firm-Verified Profile</span>`);
    }
    if (a.googleRating) {
      const rText = `★ ${escapeHtml(a.googleRating)}${a.googleReviews ? ` (${escapeHtml(a.googleReviews)} Google reviews)` : ''}`;
      tags.push(
        a.googleMapsUrl
          ? `<a href="${escapeHtml(a.googleMapsUrl)}" target="_blank" rel="noopener noreferrer" class="tald-tag tald-tag--green tald-rating-link">${rText} ↗</a>`
          : `<span class="tald-tag tald-tag--green">${rText}</span>`
      );
    }

    const dlRow = (label, value) => {
      if (!value) return '';
      return `<div class="tald-trust-list__row"><dt>${escapeHtml(label)}</dt><dd>${escapeHtml(value)}</dd></div>`;
    };

    const highlightsHtml =
      a.highlights && a.highlights.length
        ? `<div style="margin-top:16px;"><strong style="display:block;font-size:0.95rem;margin-bottom:8px;">Notable Focus &amp; Track Record</strong><ul style="margin:0;padding-left:18px;display:grid;gap:6px;font-size:0.88rem;color:var(--tald-ink-secondary);">${a.highlights
            .map((x) => `<li>${escapeHtml(x)}</li>`)
            .join('')}</ul><p style="margin:6px 0 0;font-size:0.76rem;color:var(--tald-ink-muted);">Past results or recognitions do not guarantee similar outcomes in future cases.</p></div>`
        : '';

    credBody.innerHTML = `
      ${tags.length ? `<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">${tags.join('')}</div>` : ''}
      <p style="margin:0 0 16px;color:var(--tald-ink-secondary);line-height:1.6;font-size:0.95rem;">${escapeHtml(a.bio || a.summary)}</p>
      <dl class="tald-trust-list" style="margin:0;">
        ${dlRow('Bar admissions', (a.barAdmissions || []).join(' · '))}
        ${dlRow('Memberships', (a.memberships || []).join(' · '))}
        ${dlRow('Specialties', (a.specialties || []).join(' · '))}
        ${dlRow('Languages', (a.languages || []).join(', '))}
        ${dlRow('Office', a.officeAddress || locLabel)}
      </dl>
      ${highlightsHtml}
      <div class="tald-form-actions" style="margin-top:20px;flex-wrap:wrap;">
        <a href="${escapeHtml(cfg.reviewsUrl)}" class="tald-btn tald-btn--secondary tald-btn--sm">Leave a Review</a>
        <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-cred-request>Request Case Review with ${escapeHtml(a.name)}</button>
      </div>
    `;

    const reqBtn = credBody.querySelector('[data-tald-cred-request]');
    if (reqBtn) {
      reqBtn.addEventListener('click', () => {
        credDialog.close();
        openIntakeDialog(fullLabel, locLabel, a.id);
      });
    }

    if (!credDialog.open) credDialog.showModal();
  }

  /* ---------------------------------------------------------
     Global Delegated Clicks + FAQ Expand/Collapse All
     --------------------------------------------------------- */
  document.addEventListener('click', (e) => {
    const intakeBtn = e.target.closest('[data-tald-open-intake]');
    if (intakeBtn) {
      e.preventDefault();
      const att = intakeBtn.dataset.taldAttorney || null;
      const attId = intakeBtn.dataset.taldAttorneyId || null;
      const jur = intakeBtn.dataset.taldJurisdiction || null;
      openIntakeDialog(att, jur, attId);
      return;
    }

    const credBtn = e.target.closest('[data-tald-open-credentials]');
    if (credBtn) {
      e.preventDefault();
      openCredentials(credBtn.dataset.taldOpenCredentials);
    }
  });

  const faqToggle = document.querySelector('[data-tald-faq-toggle]');
  const faqList = document.querySelector('[data-tald-faq-list]');
  if (faqToggle && faqList) {
    const syncFaqBtn = () => {
      const items = Array.from(faqList.querySelectorAll('details'));
      const allOpen = items.length > 0 && items.every((d) => d.open);
      faqToggle.setAttribute('aria-expanded', allOpen ? 'true' : 'false');
      faqToggle.textContent = allOpen ? 'Collapse all' : 'Expand all';
    };

    faqToggle.addEventListener('click', () => {
      const items = Array.from(faqList.querySelectorAll('details'));
      const openNext = faqToggle.getAttribute('aria-expanded') !== 'true';
      items.forEach((d) => {
        d.open = openNext;
      });
      syncFaqBtn();
    });

    faqList.addEventListener('toggle', syncFaqBtn, true);
  }

  /* ---------------------------------------------------------
     For Law Firms — Verification / Partnership Form
     --------------------------------------------------------- */
  const firmForm = document.querySelector('[data-tald-firm-claim-form]');
  if (firmForm) {
    const firmErr = firmForm.querySelector('[data-tald-firm-error]');
    const firmSubmit = firmForm.querySelector('[data-tald-firm-submit]');
    const firmSuccess = document.querySelector('[data-tald-firm-success]');
    const firmSuccessDetail = document.querySelector('[data-tald-firm-success-detail]');

    firmForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (firmErr) {
        firmErr.hidden = true;
        firmErr.textContent = '';
      }
      const fd = new FormData(firmForm);
      const payload = {
        inquiry_type: 'firm_claim',
        name: String(fd.get('name') || '').trim(),
        firm_name: String(fd.get('firm_name') || '').trim(),
        email: String(fd.get('email') || '').trim(),
        jurisdiction: String(fd.get('jurisdiction') || '').trim(),
        description: String(fd.get('description') || '').trim(),
        company_website: String(fd.get('company_website') || ''),
        source_url: window.location.href,
      };
      if (payload.name.length < 2 || !payload.email.includes('@')) {
        if (firmErr) {
          firmErr.textContent = 'Please enter your name and a valid law firm email address.';
          firmErr.hidden = false;
        }
        return;
      }
      const orig = firmSubmit ? firmSubmit.textContent : 'Submit';
      if (firmSubmit) {
        firmSubmit.disabled = true;
        firmSubmit.textContent = 'Submitting…';
      }
      try {
        const res = await fetch(cfg.restUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Could not submit inquiry. Please try again.');
        }
        firmForm.reset();
        firmForm.hidden = true;
        if (firmSuccessDetail) {
          firmSuccessDetail.textContent = `Reference ${data.ref} — confirmation sent to ${payload.email}. We will follow up within 1 business day.`;
        }
        if (firmSuccess) firmSuccess.hidden = false;
      } catch (err) {
        if (firmErr) {
          firmErr.textContent = err.message || 'Submission failed. Please try again.';
          firmErr.hidden = false;
        }
      } finally {
        if (firmSubmit) {
          firmSubmit.disabled = false;
          firmSubmit.textContent = orig;
        }
      }
    });
  }

  /* ---------------------------------------------------------
     Scalable Top Navigation Mega-Menus & Mobile Drawer
     --------------------------------------------------------- */
  const navTriggers = Array.from(document.querySelectorAll('[data-tald-menu-trigger]'));
  const closeAllMenus = (restoreFocusBtn) => {
    navTriggers.forEach((btn) => {
      const panelId = btn.dataset.taldMenuTrigger;
      const panel = panelId ? document.getElementById(panelId) : null;
      btn.setAttribute('aria-expanded', 'false');
      if (panel) panel.hidden = true;
    });
    if (restoreFocusBtn) restoreFocusBtn.focus();
  };

  navTriggers.forEach((btn) => {
    const panelId = btn.dataset.taldMenuTrigger;
    const panel = panelId ? document.getElementById(panelId) : null;
    if (!panel) return;

    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const willOpen = btn.getAttribute('aria-expanded') !== 'true';
      closeAllMenus();
      if (willOpen) {
        btn.setAttribute('aria-expanded', 'true');
        panel.hidden = false;
      }
    });

    btn.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        closeAllMenus();
        btn.setAttribute('aria-expanded', 'true');
        panel.hidden = false;
        const firstLink = panel.querySelector('a');
        if (firstLink) firstLink.focus();
      }
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.tald-nav-group')) {
      closeAllMenus();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const activeTrigger = navTriggers.find((b) => b.getAttribute('aria-expanded') === 'true');
      if (activeTrigger) {
        closeAllMenus(activeTrigger);
      }
    }
  });

  const mobileNavDialog = document.getElementById('tald-mobile-nav-dialog');
  if (mobileNavDialog) {
    wireDialog(mobileNavDialog);
    document.querySelectorAll('[data-tald-open-mobile-nav]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!mobileNavDialog.open) mobileNavDialog.showModal();
      });
    });
    mobileNavDialog.addEventListener('click', (e) => {
      if (e.target.closest('[data-tald-close-mobile-nav]')) {
        mobileNavDialog.close();
      }
    });
  }

  /* ---------------------------------------------------------
     Accessible Click / Escape Field Info Tooltips (Intake Modal)
     --------------------------------------------------------- */
  const tipBtns = Array.from(document.querySelectorAll('[data-tald-tip-btn]'));
  const closeAllTips = () => {
    tipBtns.forEach((b) => {
      b.setAttribute('aria-expanded', 'false');
      b.closest('.tald-tip')?.classList.remove('is-open');
    });
  };

  tipBtns.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const wrap = btn.closest('.tald-tip');
      const willOpen = btn.getAttribute('aria-expanded') !== 'true';
      closeAllTips();
      if (willOpen && wrap) {
        btn.setAttribute('aria-expanded', 'true');
        wrap.classList.add('is-open');
      }
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.tald-tip')) {
      closeAllTips();
    }
  });

  /* ---------------------------------------------------------
     Interactive Statute of Limitations & Evidence Calculator
     --------------------------------------------------------- */
  const solRoot = document.querySelector('[data-tald-sol]');
  const solDataEl = document.getElementById('tald-sol-data');
  if (solRoot && solDataEl) {
    let solItems = [];
    try {
      solItems = JSON.parse(solDataEl.textContent || '[]');
    } catch (_err) {
      solItems = [];
    }

    const byId = new Map(solItems.map((it) => [it.id, it]));
    const byCode = new Map(solItems.map((it) => [String(it.code || '').toUpperCase(), it]));
    const selectEl = solRoot.querySelector('[data-tald-sol-select]');
    const dateEl = solRoot.querySelector('[data-tald-sol-date]');
    const dateClearBtn = solRoot.querySelector('[data-tald-sol-date-clear]');
    const calcBox = solRoot.querySelector('[data-tald-sol-calc]');
    const filterBtns = Array.from(solRoot.querySelectorAll('[data-tald-sol-filter]'));
    const searchEl = solRoot.querySelector('[data-tald-sol-search]');
    const countEl = solRoot.querySelector('[data-tald-sol-count]');
    const rows = Array.from(solRoot.querySelectorAll('[data-tald-sol-row]'));

    let currentItem = byId.get(selectEl?.value) || solItems[0] || null;
    let activeFilter = 'ALL';

    const formatDate = (d) =>
      d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', timeZone: 'UTC' });

    const addYearsUtc = (isoDate, years) => {
      const [y, m, d] = isoDate.split('-').map(Number);
      if (!y || !m || !d) return null;
      return new Date(Date.UTC(y + years, m - 1, d));
    };

    const addDaysUtc = (isoDate, days) => {
      const [y, m, d] = isoDate.split('-').map(Number);
      if (!y || !m || !d) return null;
      return new Date(Date.UTC(y, m - 1, d + days));
    };

    const daysUntil = (targetUtc) => {
      const now = new Date();
      const todayUtc = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate());
      return Math.round((targetUtc.getTime() - todayUtc) / 86400000);
    };

    const describeRemaining = (days, expiredText) => {
      if (days < 0) return expiredText;
      if (days === 0) return 'Today — confirm immediately with licensed counsel.';
      if (days <= 90) return `URGENT: ~${days} days remaining.`;
      return `~${days.toLocaleString('en-US')} days remaining from today.`;
    };

    const updateCalculatedDates = () => {
      if (!calcBox || !dateEl || !currentItem) return;
      const rawDate = (dateEl.value || '').trim();
      if (dateClearBtn) dateClearBtn.hidden = !rawDate;
      if (!rawDate) {
        calcBox.hidden = true;
        return;
      }

      const eldDate = addDaysUtc(rawDate, 180);
      const piDate = currentItem.piYears ? addYearsUtc(rawDate, Number(currentItem.piYears)) : null;
      const wdDate = currentItem.wdYears ? addYearsUtc(rawDate, Number(currentItem.wdYears)) : null;

      const eldDateEl = solRoot.querySelector('[data-tald-sol-eld-date]');
      const eldSubEl = solRoot.querySelector('[data-tald-sol-eld-sub]');
      const piDateEl = solRoot.querySelector('[data-tald-sol-pi-date]');
      const piSubEl = solRoot.querySelector('[data-tald-sol-pi-sub]');
      const wdDateEl = solRoot.querySelector('[data-tald-sol-wd-date]');
      const wdSubEl = solRoot.querySelector('[data-tald-sol-wd-sub]');

      if (eldDate && eldDateEl && eldSubEl) {
        const dEld = daysUntil(eldDate);
        eldDateEl.textContent = formatDate(eldDate);
        eldSubEl.textContent = describeRemaining(
          dEld,
          '6-month FMCSA ELD retention window has passed—issue spoliation demand immediately for remaining records.'
        );
        eldDateEl.closest('.tald-sol__calc-item')?.classList.toggle('is-expired', dEld < 0);
      }

      if (piDate && piDateEl && piSubEl) {
        const dPi = daysUntil(piDate);
        piDateEl.textContent = formatDate(piDate);
        piSubEl.textContent = describeRemaining(
          dPi,
          'Standard window may have passed—verify tolling or exception rules with local counsel.'
        );
        piDateEl.closest('.tald-sol__calc-item')?.classList.toggle('is-expired', dPi < 0);
      }

      if (wdDate && wdDateEl && wdSubEl) {
        const dWd = daysUntil(wdDate);
        wdDateEl.textContent = formatDate(wdDate);
        wdSubEl.textContent = describeRemaining(
          dWd,
          'Standard window may have passed—verify wrongful death / appointment rules immediately.'
        );
        wdDateEl.closest('.tald-sol__calc-item')?.classList.toggle('is-expired', dWd < 0);
      }

      calcBox.hidden = false;
    };

    const renderSelected = (item, syncUrl = false) => {
      if (!item) return;
      currentItem = item;
      if (selectEl && selectEl.value !== item.id) {
        selectEl.value = item.id;
      }

      const nameEl = solRoot.querySelector('[data-tald-sol-name]');
      const statuteEl = solRoot.querySelector('[data-tald-sol-statute]');
      const badgeEl = solRoot.querySelector('[data-tald-sol-badge]');
      const piEl = solRoot.querySelector('[data-tald-sol-pi]');
      const wdEl = solRoot.querySelector('[data-tald-sol-wd]');
      const faultEl = solRoot.querySelector('[data-tald-sol-fault]');
      const govEl = solRoot.querySelector('[data-tald-sol-gov]');
      const noteEl = solRoot.querySelector('[data-tald-sol-note]');
      const intakeBtn = solRoot.querySelector('[data-tald-sol-intake-btn]');
      const linksEl = solRoot.querySelector('[data-tald-sol-links]');

      if (nameEl) {
        nameEl.innerHTML = `${escapeHtml(item.name)} <span class="tald-sol__code">${escapeHtml(item.code)} · ${escapeHtml(item.country)}</span>`;
      }
      if (statuteEl) statuteEl.textContent = item.statute || '';
      if (badgeEl) {
        badgeEl.className = `tald-sol__badge tald-sol__badge--${item.urgency || 'standard'}`;
        badgeEl.textContent =
          item.urgency === 'critical'
            ? '1-Year Urgent Window'
            : item.urgency === 'strict'
            ? 'Strict Notice / Fault Rule'
            : 'Standard Filing Window';
      }
      if (piEl) piEl.textContent = item.piLabel || '';
      if (wdEl) wdEl.textContent = item.wdLabel || '';
      if (faultEl) faultEl.textContent = item.faultRule || '';
      if (govEl) govEl.textContent = item.govNotice || '';
      if (noteEl) noteEl.textContent = item.note || '';
      if (intakeBtn) {
        intakeBtn.dataset.taldJurisdiction = item.name;
        intakeBtn.textContent = `Confirm ${item.name} Deadline — Free Case Review`;
      }
      if (linksEl) {
        const parts = [];
        if (item.hub && item.hub.url) {
          parts.push(
            `<a href="${escapeHtml(item.hub.url)}" class="tald-btn tald-btn--secondary tald-btn--sm">${escapeHtml(item.hub.label)} →</a>`
          );
        }
        (item.cities || []).forEach((c) => {
          if (c.url) {
            parts.push(`<a href="${escapeHtml(c.url)}" class="tald-sol__city-chip">${escapeHtml(c.label)}</a>`);
          }
        });
        linksEl.innerHTML = parts.join('');
      }

      rows.forEach((tr) => {
        tr.classList.toggle('is-selected', tr.dataset.taldSolRow === item.id);
      });

      updateCalculatedDates();

      if (syncUrl && window.history && typeof window.history.replaceState === 'function') {
        const url = new URL(window.location.href);
        url.searchParams.set('state', item.code);
        window.history.replaceState({}, '', url.toString());
      }
    };

    const applyTableFilter = () => {
      const q = (searchEl?.value || '').trim().toLowerCase();
      let shown = 0;
      rows.forEach((tr) => {
        const c = tr.dataset.country || '';
        const u = tr.dataset.urgency || '';
        const live = tr.dataset.live === '1';
        const hay = tr.dataset.search || '';
        let ok = true;
        if (activeFilter === 'US') ok = c === 'US';
        else if (activeFilter === 'CA') ok = c === 'CA';
        else if (activeFilter === 'STRICT') ok = u === 'critical' || u === 'strict';
        else if (activeFilter === 'LIVE') ok = live;
        if (ok && q) ok = hay.includes(q);
        tr.hidden = !ok;
        if (ok) shown += 1;
      });
      if (countEl) {
        countEl.textContent = `Showing ${shown} of ${rows.length} jurisdictions — click any row to load it in the calculator above.`;
      }
    };

    selectEl?.addEventListener('change', () => {
      renderSelected(byId.get(selectEl.value), true);
    });

    dateEl?.addEventListener('change', updateCalculatedDates);
    dateClearBtn?.addEventListener('click', () => {
      if (dateEl) dateEl.value = '';
      updateCalculatedDates();
    });

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeFilter = btn.dataset.taldSolFilter || 'ALL';
        filterBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
        applyTableFilter();
      });
    });

    searchEl?.addEventListener('input', applyTableFilter);

    solRoot.addEventListener('click', (e) => {
      const pickBtn = e.target.closest('[data-tald-sol-pick]');
      if (!pickBtn) return;
      const item = byId.get(pickBtn.dataset.taldSolPick);
      if (item) {
        renderSelected(item, true);
        solRoot.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });

    // Hydrate from URL query (?state=TX or ?jurisdiction=ON) for direct link-magnet deep links
    const params = new URLSearchParams(window.location.search);
    const paramCode = (params.get('state') || params.get('jurisdiction') || '').trim().toUpperCase();
    if (paramCode && byCode.has(paramCode)) {
      renderSelected(byCode.get(paramCode), false);
    }
  }

  /* ---------------------------------------------------------
     Native Attorney Review Form (/truck-accident-lawyers-reviews/)
     --------------------------------------------------------- */
  const reviewForm = document.querySelector('[data-tald-review-form]');
  if (reviewForm) {
    const revErr = reviewForm.querySelector('[data-tald-review-error]');
    const revSubmit = reviewForm.querySelector('[data-tald-review-submit]');
    const revSuccess = document.querySelector('[data-tald-review-success]');
    const revSuccessDetail = document.querySelector('[data-tald-review-success-detail]');

    reviewForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (revErr) {
        revErr.hidden = true;
        revErr.textContent = '';
      }
      const fd = new FormData(reviewForm);
      const payload = {
        inquiry_type: 'attorney_review',
        attorney: String(fd.get('attorney') || '').trim(),
        jurisdiction: String(fd.get('jurisdiction') || '').trim(),
        website: String(fd.get('website') || '').trim(),
        rating: Number(fd.get('rating') || 0),
        description: String(fd.get('description') || '').trim(),
        name: String(fd.get('name') || '').trim(),
        email: String(fd.get('email') || '').trim(),
        company_website: String(fd.get('company_website') || ''),
        source_url: window.location.href,
      };
      if (payload.attorney.length < 2) {
        if (revErr) {
          revErr.textContent = 'Please enter the lawyer or law firm name.';
          revErr.hidden = false;
        }
        return;
      }
      if (payload.jurisdiction.length < 2) {
        if (revErr) {
          revErr.textContent = 'Please enter the lawyer’s city and state or province.';
          revErr.hidden = false;
        }
        return;
      }
      if (!payload.rating || payload.rating < 1 || payload.rating > 5) {
        if (revErr) {
          revErr.textContent = 'Please select a rating between 1 and 5 stars.';
          revErr.hidden = false;
        }
        return;
      }
      if (payload.description.length < 15) {
        if (revErr) {
          revErr.textContent = 'Please share a brief description of your experience (at least 15 characters).';
          revErr.hidden = false;
        }
        return;
      }
      const orig = revSubmit ? revSubmit.textContent : 'Submit Review';
      if (revSubmit) {
        revSubmit.disabled = true;
        revSubmit.textContent = 'Submitting…';
      }
      try {
        const res = await fetch(cfg.restUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
          throw new Error(data.error || 'Could not submit review. Please try again.');
        }
        reviewForm.reset();
        reviewForm.hidden = true;
        if (revSuccessDetail) {
          revSuccessDetail.textContent = `Reference ${data.ref} logged for ${payload.attorney} (${payload.rating}/5 stars).`;
        }
        if (revSuccess) {
          revSuccess.hidden = false;
          revSuccess.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      } catch (err) {
        if (revErr) {
          revErr.textContent = err.message || 'Submission failed. Please try again.';
          revErr.hidden = false;
        }
      } finally {
        if (revSubmit) {
          revSubmit.disabled = false;
          revSubmit.textContent = orig;
        }
      }
    });
  }

  /* ---------------------------------------------------------
     Interactive FMCSA / USDOT Carrier Safety & Evidence Lookup
     --------------------------------------------------------- */
  const usdotRoot = document.querySelector('[data-tald-usdot]');
  if (usdotRoot) {
    const numEl = usdotRoot.querySelector('[data-tald-usdot-num]');
    const mcEl = usdotRoot.querySelector('[data-tald-usdot-mc]');
    const nameEl = usdotRoot.querySelector('[data-tald-usdot-name]');
    const freightEl = usdotRoot.querySelector('[data-tald-usdot-freight]');
    const factorEls = Array.from(usdotRoot.querySelectorAll('[data-tald-usdot-factor]'));

    const titleEl = usdotRoot.querySelector('[data-tald-usdot-summary-title]');
    const subEl = usdotRoot.querySelector('[data-tald-usdot-summary-sub]');
    const badgeEl = usdotRoot.querySelector('[data-tald-usdot-badge]');
    const smsLink = usdotRoot.querySelector('[data-tald-usdot-sms-link]');
    const smsLabel = usdotRoot.querySelector('[data-tald-usdot-sms-label]');
    const floorEl = usdotRoot.querySelector('[data-tald-usdot-floor]');
    const ruleEl = usdotRoot.querySelector('[data-tald-usdot-rule]');
    const checklistEl = usdotRoot.querySelector('[data-tald-usdot-checklist]');
    const copyBtn = usdotRoot.querySelector('[data-tald-usdot-copy]');

    const freightMeta = {
      general: {
        floor: '$750,000',
        rule: '49 CFR § 387.9',
        badge: '49 CFR Part 387 · $750K Minimum',
        urgency: 'standard',
        extra: 'Check FMCSA Licensing & Insurance (L&I) for primary $750K–$1M policies plus stacked corporate umbrella/excess layers.',
      },
      oil_bulk: {
        floor: '$1,000,000',
        rule: '49 CFR § 387.9',
        badge: 'Oil / Bulk · $1M Federal Floor',
        urgency: 'strict',
        extra: 'Bulk oil and liquid haulers carry higher federal floors ($1M minimum) and strict cargo-tank inspection records under 49 CFR Part 180.',
      },
      hazmat: {
        floor: '$5,000,000',
        rule: '49 CFR § 387.9 (HM)',
        badge: 'Hazmat · $5M Federal Floor',
        urgency: 'critical',
        extra: 'Hazardous-materials placarded rigs must maintain $5,000,000 minimum financial responsibility plus shipping papers and HM endorsement records.',
      },
      passenger: {
        floor: '$5,000,000',
        rule: '49 CFR § 387.33',
        badge: 'Passenger Carrier · $5M Floor',
        urgency: 'critical',
        extra: 'Interstate motorcoaches (16+ passengers) carry a $5,000,000 federal liability floor and strict driver medical & fatigue rules.',
      },
      cross_border: {
        floor: '$750K–$5M + CAD',
        rule: 'FMCSA + Transport Canada NSC',
        badge: 'Cross-Border · Dual US/CA Rules',
        urgency: 'strict',
        extra: 'Preserve U.S. FMCSA SAFER/SMS records, Canadian National Safety Code (NSC) carrier profile, and ACE/ACI customs eManifests before the rig crosses back.',
      },
    };

    const factorNotes = {
      fatigue: 'Demand 6 months of raw ELD CSV telemetry, Qualcomm/Samsara dispatch messages, fuel cards, and toll timestamps to expose Hours-of-Service (49 CFR Part 395) fatigue violations.',
      mechanical: 'Lock down the physical tractor-trailer before repair, plus 12 months of Driver Vehicle Inspection Reports (DVIRs), brake/tire shop invoices, and NHTSA recall history.',
      cargo: 'Subpoena the bill of lading, scale/weigh-station tickets, and warehouse loading records to evaluate shipper/loader liability under 49 CFR Part 393 cargo-securement rules.',
      broker: 'Demand broker-carrier agreements and rate confirmations to evaluate negligent selection claims against the freight broker or 3PL.',
      impairment: 'Verify compliance with mandatory 49 CFR § 382.303 post-accident alcohol testing (within 8 hours) and controlled-substance testing (within 32 hours).',
      chameleon: 'Compare registered physical addresses, officers, and VIN histories on FMCSA SAFER/L&I to uncover reincarnated "chameleon" carrier ownership.',
    };

    let lastPlainSummary = '';

    const updateLookup = (syncUrl = false) => {
      const rawDot = (numEl?.value || '').replace(/\D+/g, '').slice(0, 8);
      const rawMc = (mcEl?.value || '').trim().toUpperCase();
      const rawName = (nameEl?.value || '').trim();
      const freightKey = freightEl?.value || 'general';
      const fm = freightMeta[freightKey] || freightMeta.general;
      const checked = factorEls.filter((c) => c.checked).map((c) => c.value);

      if (titleEl) {
        if (rawDot && rawName) {
          titleEl.textContent = `${rawName} — USDOT #${rawDot}`;
        } else if (rawDot) {
          titleEl.textContent = `USDOT #${rawDot} — Official FMCSA Launchpad`;
        } else if (rawName) {
          titleEl.textContent = `${rawName} — Official FMCSA Launchpad`;
        } else {
          titleEl.textContent = 'Official FMCSA Verification Launchpad';
        }
      }

      if (subEl) {
        const parts = [];
        if (rawDot) parts.push(`Direct SMS profile ready for USDOT #${rawDot}`);
        if (rawMc) parts.push(`Docket ${rawMc}`);
        if (rawName) parts.push(`Carrier "${rawName}"`);
        subEl.textContent = parts.length
          ? `${parts.join(' · ')}. Click any official .gov database below to verify safety scores, crash history, and insurance filings.`
          : 'Enter a USDOT number above to generate a direct carrier profile link, or open the official federal search portals below.';
      }

      if (smsLink) {
        smsLink.href = rawDot
          ? `https://ai.fmcsa.dot.gov/SMS/Carrier/${encodeURIComponent(rawDot)}/Overview.aspx`
          : 'https://ai.fmcsa.dot.gov/SMS/Search/Index.aspx';
      }
      if (smsLabel) {
        smsLabel.textContent = rawDot
          ? `Open Direct SMS Profile for USDOT #${rawDot} →`
          : 'Open FMCSA SMS Safety Profile →';
      }

      if (badgeEl) {
        badgeEl.className = `tald-sol__badge tald-sol__badge--${fm.urgency}`;
        badgeEl.textContent = fm.badge;
      }
      if (floorEl) floorEl.textContent = fm.floor;
      if (ruleEl) ruleEl.textContent = fm.rule;

      const items = [
        `Send a formal <strong>72-hour spoliation letter</strong> to preserve the tractor-trailer, ECM black-box data, and cab dashcam video${rawDot ? ` for USDOT #${escapeHtml(rawDot)}` : ''}.`,
        fm.extra,
        ...checked.map((k) => factorNotes[k]).filter(Boolean),
        'Verify primary, excess/umbrella insurance filings and federal <strong>MCS-90</strong> endorsements via FMCSA Licensing &amp; Insurance (L&amp;I).',
      ];

      if (checklistEl) {
        checklistEl.innerHTML = items.map((t) => `<li>${t}</li>`).join('');
      }

      const plainItems = items.map((t, i) => `${i + 1}. ${t.replace(/<[^>]+>/g, '')}`);
      lastPlainSummary = [
        'TALD FMCSA / USDOT CARRIER LOOKUP NOTES',
        `USDOT #: ${rawDot || 'Not entered'}`,
        `MC / MX #: ${rawMc || 'Not entered'}`,
        `Carrier Name: ${rawName || 'Not entered'}`,
        `Federal Liability Floor: ${fm.floor} (${fm.rule})`,
        `FMCSA SMS URL: ${smsLink ? smsLink.href : 'https://ai.fmcsa.dot.gov/SMS/Search/Index.aspx'}`,
        'FMCSA SAFER Snapshot: https://safer.fmcsa.dot.gov/CompanySnapshot.aspx',
        'FMCSA Licensing & Insurance: https://li-public.fmcsa.dot.gov/LIVIEW/pkg_carrquery.prc_carrlist',
        '',
        'PRIORITIZED EVIDENCE CHECKLIST:',
        ...plainItems,
      ].join('\n');

      if (syncUrl && window.history && typeof window.history.replaceState === 'function') {
        const url = new URL(window.location.href);
        if (rawDot) url.searchParams.set('usdot', rawDot);
        else url.searchParams.delete('usdot');
        window.history.replaceState({}, '', url.toString());
      }
    };

    numEl?.addEventListener('input', () => updateLookup(true));
    mcEl?.addEventListener('input', () => updateLookup(false));
    nameEl?.addEventListener('input', () => updateLookup(false));
    freightEl?.addEventListener('change', () => updateLookup(false));
    factorEls.forEach((c) => c.addEventListener('change', () => updateLookup(false)));

    copyBtn?.addEventListener('click', async () => {
      if (!lastPlainSummary) updateLookup(false);
      try {
        await navigator.clipboard.writeText(lastPlainSummary);
        const orig = copyBtn.textContent;
        copyBtn.textContent = 'Copied to Clipboard ✓';
        setTimeout(() => {
          copyBtn.textContent = orig;
        }, 2200);
      } catch {
        // Fallback when clipboard permission is unavailable
        const orig = copyBtn.textContent;
        copyBtn.textContent = 'Copy unavailable — select text above';
        setTimeout(() => {
          copyBtn.textContent = orig;
        }, 2400);
      }
    });

    const params = new URLSearchParams(window.location.search);
    const paramDot = (params.get('usdot') || params.get('dot') || '').replace(/\D+/g, '').slice(0, 8);
    if (paramDot && numEl) {
      numEl.value = paramDot;
    }
    updateLookup(false);
  }

  /* ---------------------------------------------------------
     v1.3.0 Verified Plaintiff Trucking Counsel Badge Builder
     --------------------------------------------------------- */
  const badgeBuilder = document.querySelector('[data-tald-badge-builder]');
  if (badgeBuilder) {
    const sel = badgeBuilder.querySelector('[data-tald-badge-select]');
    const preview = badgeBuilder.querySelector('[data-tald-badge-preview]');
    const codeEl = badgeBuilder.querySelector('[data-tald-badge-code]');
    const copyBtn = badgeBuilder.querySelector('[data-tald-badge-copy]');

    const buildSnippet = () => {
      const opt = sel && sel.options[sel.selectedIndex];
      const url = (opt && opt.value) || 'https://truckaccidentlawyersdir.com/';
      const label = (opt && opt.dataset && opt.dataset.label) || 'US & Canada';
      const html = `<a href="${escapeHtml(url)}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:10px;padding:10px 16px;border-radius:10px;background:#0F2937;color:#FFFFFF;text-decoration:none;font-family:system-ui,-apple-system,sans-serif;border:1px solid #1E4E5F;"><span style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:999px;background:#0E7490;font-weight:700;font-size:14px;">✓</span><span style="display:flex;flex-direction:column;line-height:1.25;"><strong style="font-size:13px;letter-spacing:0.01em;">Verified Plaintiff Trucking Counsel</strong><span style="font-size:11px;color:#CBD5E1;">Truck Accident Lawyers Directory · ${escapeHtml(label)} (2027)</span></span></a>`;
      if (preview) preview.innerHTML = html;
      if (codeEl) codeEl.value = html;
    };

    sel?.addEventListener('change', buildSnippet);
    copyBtn?.addEventListener('click', async () => {
      if (!codeEl || !codeEl.value) buildSnippet();
      try {
        await navigator.clipboard.writeText(codeEl.value);
        const orig = copyBtn.textContent;
        copyBtn.textContent = 'Copied Badge HTML ✓';
        setTimeout(() => { copyBtn.textContent = orig; }, 2200);
      } catch {
        codeEl?.select();
        const orig = copyBtn.textContent;
        copyBtn.textContent = 'Press Cmd/Ctrl+C to copy';
        setTimeout(() => { copyBtn.textContent = orig; }, 2200);
      }
    });

    buildSnippet();
  }
})();
