# SwasthoLink — UI/UX Guidelines

**Status:** Specification; implementation and release evidence are tracked separately.

## Interaction standards

Web discovery-first; Account single-purpose identity flow; Portal calm personal-health navigation; Provider dense workspace with persistent context; Admin review queues and audit. Public pages may index published content; protected pages noindex plus authentication (robots is not security). Use plain language, consistent labels and explicit active patient/workspace. On mobile collapse filter sidebar into drawer; keep search accessible. Use responsive tables/cards without hiding critical actions. Never render placeholder PHI.

## States

Loading skeleton with accessible progress; empty state explains next action; error gives safe reason and retry when safe; denied state avoids resource disclosure; offline state never presents stale data as fresh; success follows confirmed API response. Confirm revoke, disconnect, archive and clinical completion; explain consequence. Preserve input on recoverable validation errors; never persist secrets. Keyboard navigation, focus restoration, labelled controls, screen reader errors, reduced motion, contrast testing. Target WCAG 2.2 AA as proposed acceptance, not claimed compliance.

## Clinical experience

Distinguish imported vs clinician-entered data and AI draft vs verified record. Display dates, source, units and missing values. No unverified claims, diagnosis by UI, or implied urgent availability. Connection status and consent status separate. Sharing preview shows exact recipient, scope, expiry. Show uncertainty and source links for AI. For every page use application specification, route registry and contract; approval requires visual preview and downloadable SVG/PNG where designing new UI.

## Application of this guideline

Design approval and page-specific acceptance requirements apply to new UI work, not to documentation editing. Existing page inventory and feature boundaries remain unchanged.

## D19 — mounted application UX

Preserve approved page content and layouts, canonical navigation, loading/empty/error states, keyboard and responsive behavior. Test cross-app navigation and session expiry at the single origin. No new pages or redesign implied.
