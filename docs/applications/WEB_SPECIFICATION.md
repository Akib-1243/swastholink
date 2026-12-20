# SwasthoLink — Web Specification

**Status:** Specification; implementation and release evidence are tracked separately.

## Purpose and layout

Public discovery and ecosystem gateway; no private records.
Use approved Premium Homepage Concept B styling as visual direction, not proof of implemented UI. Search concept is pending approval. Responsive layout: desktop navigation, mobile drawer or compact navigation, visible focus, readable labels, keyboard access. Every page has loading, empty, denied, error and success states where applicable. Clinical data must not be cached publicly. All write actions require API validation and permission; no fake success. The following are page-level design requirements, not approved final field inventories. Exact page-specific DTOs and actions need review against [API contracts](../api/API_CONTRACTS.md) and [schema](../database/DATABASE_SCHEMA.md).

## Approved content and listing plan (2026-12-20)

The owner approved this plan on 2026-12-20, after a comparison with Zocdoc, Practo, Apollo 24|7 and DocTime. Where a listed field is not in the Discovery API yet, the page leaves it out until Laravel publishes it. Search boxes appear only on `/search`; other pages link to it.

| Listing       | Card shows                                                                                                        | Filters (visible chips)                                       | Default order         |
| ------------- | ----------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------- | --------------------- |
| Professionals | Photo, name, specialty, verified registration, workplace and area, video or in person, fee, next three free times | Today or this week, specialty, video, gender, fee range, area | Soonest free time     |
| Organizations | Name, type, area, open now or 24 hours, emergency badge, main departments                                         | Type, area, emergency, open now                               | Nearest, then name    |
| Tests         | Name, plain-language purpose, fasting, result time, price from                                                    | Category, home sample                                         | Popular               |
| Packages      | Name, test count, who it is for, main tests, price                                                                | Diabetes, heart, women, seniors, yearly check                 | Popular               |
| Specialties   | Name and common problems in plain words                                                                           | None                                                          | Common problems first |
| Services      | Service, what is included, duration, price                                                                        | At home or at a facility                                      | Fixed order           |

Detail pages:

- Professional: about, qualifications, experience, languages; places of practice with fee and times; conditions treated; booking box (day, time, sign in to confirm); reviews when that feature exists.
- Organization: address, map, phone, emergency information first, departments, its professionals, tests and opening hours.
- Test: what it checks, preparation, result time, labs with prices.
- Package: included tests, who it is for, preparation, where to book.

Other pages: Home keeps the hero with popular links (no search box), specialties, how it works, privacy promises and provider gateways. `/search` holds the only search box, with results grouped by category. About, How it works, FAQ, Contact and Partners are short copy ending in one clear action. Help groups topics by audience. News and Careers show card lists with an empty state. Privacy, Terms and Cookies are plain text with a table of contents.

Available from the API today: names, specialties, verified status, next free time, available times, facility addresses, test specimen type, and the `available=today|week` filter. Needs new Laravel fields first: fee, experience, qualifications, photo, video visits, gender, opening hours, emergency, departments, test price, preparation, result time, and area or distance search.

## Full application page requirements (30 routes)

### `/`

- Access: Public.
- Sections: Utility bar, navigation, premium hero, universal search, trust principles, six categories, specialties, professionals, organizations, health capabilities, audience gateways, interoperability, FAQ, CTA, footer.
- Fields/actions: Search text/location/category; explore; sign in or register through Account.
- Integration: Discovery public projections; no invented metrics.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(marketing)/page.tsx`.

### `/about`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(marketing)/about/page.tsx`.

### `/careers`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/web/src/app/(marketing)/careers/page.tsx`.

### `/careers/[slug]`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/web/src/app/(marketing)/careers/[slug]/page.tsx`.

### `/contact`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(marketing)/contact/page.tsx`.

### `/cookies`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/web/src/app/(legal)/cookies/page.tsx`.

### `/faq`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(marketing)/faq/page.tsx`.

### `/help`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/web/src/app/(marketing)/help/page.tsx`.

### `/help/[slug]`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/web/src/app/(marketing)/help/[slug]/page.tsx`.

### `/how-it-works`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(marketing)/how-it-works/page.tsx`.

### `/news`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/web/src/app/(marketing)/news/page.tsx`.

### `/news/[slug]`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: authorized navigation and action succeed with real API data; denied, empty, loading, validation, conflict and failure states verified; keyboard/mobile access; audit consequential writes.
- Target source path: `apps/web/src/app/(marketing)/news/[slug]/page.tsx`.

### `/organizations`

- Access: Public.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/organizations/page.tsx`.

### `/organizations/[organizationType]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/organizations/[organizationType]/page.tsx`.

### `/organizations/[organizationType]/[slug]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/organizations/[organizationType]/[slug]/page.tsx`.

### `/packages`

- Access: Public.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/packages/page.tsx`.

### `/packages/[slug]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/packages/[slug]/page.tsx`.

### `/partners`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(marketing)/partners/page.tsx`.

### `/privacy`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(legal)/privacy/page.tsx`.

### `/professionals`

- Access: Public.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/professionals/page.tsx`.

### `/professionals/[profession]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/professionals/[profession]/page.tsx`.

### `/professionals/[profession]/[slug]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/professionals/[profession]/[slug]/page.tsx`.

### `/search`

- Access: Public.
- Sections: Compact search, category tabs, filter sidebar/drawer, sort, result count, typed cards, pagination, footer.
- Fields/actions: q, category, location, supported filters, sort, page; view details.
- Integration: Discovery GET /api/v1/discovery; list results only.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/search/page.tsx`.

### `/services`

- Access: Public.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/services/page.tsx`.

### `/services/[slug]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/services/[slug]/page.tsx`.

### `/specialties`

- Access: Public.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/specialties/page.tsx`.

### `/specialties/[slug]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/specialties/[slug]/page.tsx`.

### `/terms`

- Access: Public.
- Sections: Header, page title, editorial content, contextual navigation, footer.
- Fields/actions: Read content; contact only via approved channel.
- Integration: Static approved content; contact submission pending explicit endpoint.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(legal)/terms/page.tsx`.

### `/tests`

- Access: Public.
- Sections: Breadcrumb, heading, search/filter toolbar, directory cards, pagination.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/tests/page.tsx`.

### `/tests/[slug]`

- Access: Public.
- Sections: Breadcrumb, public identity, verified status if supplied, overview, related offerings, contact/connection CTA.
- Fields/actions: View related profiles; protected actions redirect to Account; no invented availability.
- Integration: Discovery public category/detail endpoint; slug scoped to parent type.
- Acceptance: direct navigation works; unauthorized request denied; missing resource handled; loading/error/empty state appropriate; keyboard and mobile layout verified.
- Target source path: `apps/web/src/app/(discovery)/tests/[slug]/page.tsx`.
