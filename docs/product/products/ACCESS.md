# SwasthoLink Access

## Preserved product requirements

Owning/participating domains: HealthcareAccess, ContentManagement. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: HealthcareAccess: Availability, Bookings, Discovery, Fulfillment, HealthcarePackages, Listings, Offerings, Orders, Promotions, Reservations, Reviews, ServiceCatalog; ContentManagement: Announcements, Articles, Banners, FeaturedContent, Media, Pages, SEO.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Public visitor / service requester.

**Workflow:** Search approved projections; compare offerings; submit inquiry/booking/quotation; track actual partner outcome.

**Acceptance:** Only published fields; no guaranteed availability without confirmation; no private patient data in public cache.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
