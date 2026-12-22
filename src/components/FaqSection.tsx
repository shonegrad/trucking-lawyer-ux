import { useRef, useState } from 'react';
import { FAQS } from '../data/directory';

export function FaqSection() {
  const containerRef = useRef<HTMLDivElement>(null);
  const [allExpanded, setAllExpanded] = useState(false);

  const toggleAll = () => {
    const next = !allExpanded;
    setAllExpanded(next);
    const items = containerRef.current?.querySelectorAll('details');
    items?.forEach((d) => {
      d.open = next;
    });
  };

  const syncExpandedState = () => {
    const items = containerRef.current?.querySelectorAll('details');
    if (!items || items.length === 0) return;
    setAllExpanded(Array.from(items).every((d) => d.open));
  };

  return (
    <section id="faq" className="section" aria-labelledby="faq-heading">
      <div className="container">
        <div className="faq-header">
          <div>
            <h2 id="faq-heading" className="section-title">
              Common questions after a commercial truck crash
            </h2>
            <p className="section-lead">
              Plain-language answers covering US FMCSA rules, Canadian provincial systems, and evidence timelines.
            </p>
          </div>
          <button
            type="button"
            className="btn btn--secondary btn--sm"
            aria-expanded={allExpanded}
            onClick={toggleAll}
          >
            {allExpanded ? 'Collapse all' : 'Expand all'}
          </button>
        </div>

        <div ref={containerRef} className="faq-list">
          {FAQS.map((faq, idx) => (
            <details
              key={faq.id}
              className="faq-item"
              open={idx === 0}
              onToggle={syncExpandedState}
            >
              <summary>{faq.question}</summary>
              <div className="faq-body">
                <p>{faq.summary}</p>
                <ul>
                  {faq.bullets.map((b, i) => (
                    <li key={i}>{b}</li>
                  ))}
                </ul>
                {faq.note && <p className="faq-note">{faq.note}</p>}
              </div>
            </details>
          ))}
        </div>
      </div>
    </section>
  );
}
