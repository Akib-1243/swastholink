# SwasthoLink — Web Specification

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Purpose and layout

Public discovery and ecosystem gateway; no private records.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against API_CONTRACTS and schema.

## MVP page specification (23 routes)

### `/`

- Access: Public; P0 candidate.
- Sections: Utility bar, navigation, premium hero, universal search, trust principles, six categories, specialties, professionals, organizations, health capabilities, audience gateways, interoperability, FAQ, CTA, footer.
- Fields/actions: Search text/location/category; explore; sign in or register through Account.
- Integration: Discovery public projections; no invented metrics.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(marketing)/page.tsx`.

### `/about`

- Access: Public; P1.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(marketing)/about/page.tsx`.

### `/contact`

- Access: Public; P1.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(marketing)/contact/page.tsx`.

### `/faq`

- Access: Public; P1.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(marketing)/faq/page.tsx`.

### `/how-it-works`

- Access: Public; P1.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(marketing)/how-it-works/page.tsx`.

### `/organizations`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/organizations/page.tsx`.

### `/organizations/[organizationType]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/organizations/[organizationType]/page.tsx`.

### `/organizations/[organizationType]/[slug]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/organizations/[organizationType]/[slug]/page.tsx`.

### `/packages`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/packages/page.tsx`.

### `/packages/[slug]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/packages/[slug]/page.tsx`.

### `/partners`

- Access: Public; P1.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(marketing)/partners/page.tsx`.

### `/privacy`

- Access: Public; P0 candidate.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(legal)/privacy/page.tsx`.

### `/professionals`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/professionals/page.tsx`.

### `/professionals/[profession]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/professionals/[profession]/page.tsx`.

### `/professionals/[profession]/[slug]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/professionals/[profession]/[slug]/page.tsx`.

### `/search`

- Access: Public; P0 candidate.
- Sections: Compact search, category tabs, filter sidebar/drawer, sort, result count, typed cards, pagination, footer.
- Fields/actions: q, category, location, supported filters, sort, page; view details.
- Integration: Discovery GET /api/v1/discovery; list results only.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/search/page.tsx`.

### `/services`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/services/page.tsx`.

### `/services/[slug]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/services/[slug]/page.tsx`.

### `/specialties`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/specialties/page.tsx`.

### `/specialties/[slug]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/specialties/[slug]/page.tsx`.

### `/terms`

- Access: Public; P0 candidate.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(legal)/terms/page.tsx`.

### `/tests`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/tests/page.tsx`.

### `/tests/[slug]`

- Access: Public; P0 candidate.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Existing source path: `apps/web/src/app/(discovery)/tests/[slug]/page.tsx`.

## Full-project additional page inventory

| Path              | Access | Sections                                                             | Actions                                         | Integration                                                           |
| ----------------- | ------ | -------------------------------------------------------------------- | ----------------------------------------------- | --------------------------------------------------------------------- |
| `/careers`        | Public | Header, page title, editorial content, contextual navigation, footer | Read content; contact only via approved channel | Static approved content; contact submission pending explicit endpoint |
| `/careers/[slug]` | Public | Header, page title, editorial content, contextual navigation, footer | Read content; contact only via approved channel | Static approved content; contact submission pending explicit endpoint |
| `/cookies`        | Public | Header, page title, editorial content, contextual navigation, footer | Read content; contact only via approved channel | Static approved content; contact submission pending explicit endpoint |
| `/help`           | Public | Header, page title, editorial content, contextual navigation, footer | Read content; contact only via approved channel | Static approved content; contact submission pending explicit endpoint |
| `/help/[slug]`    | Public | Header, page title, editorial content, contextual navigation, footer | Read content; contact only via approved channel | Static approved content; contact submission pending explicit endpoint |
| `/news`           | Public | Header, page title, editorial content, contextual navigation, footer | Read content; contact only via approved channel | Static approved content; contact submission pending explicit endpoint |
| `/news/[slug]`    | Public | Header, page title, editorial content, contextual navigation, footer | Read content; contact only via approved channel | Static approved content; contact submission pending explicit endpoint |
