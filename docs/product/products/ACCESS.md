# SwasthoLink Access

**Status:** specification v1 · 20 December 2026 · supersedes the 19-line stub.
**Method:** route inventory and public-page data paths read from source this session.

Access is the only product where a person with **no prior relationship to the system**
makes a decision on public information. That makes it the product most exposed to two
failures — showing something that is not true any more, and showing something that was
never public. The product doc names both, and they are the spine of this spec:

> **Acceptance, verbatim:** *"Only published fields; no guaranteed availability without
> confirmation; no private patient data in public cache."*

Read as three separate promises: **provenance** (the data is published), **modality** (an
availability signal is not an appointment), and **boundary** (a record never leaks into a
cache). A page can satisfy one and fail the others.

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Public visitor, not signed in | search published listings, compare offerings and packages, read published reviews | see patient data; see unpublished or draft records; treat availability as a booking |
| Service requester (signed in) | submit a booking request, place an order, hold a reservation, leave one review per fulfilled booking | confirm their own booking; complete their own order |
| Organisation that fulfils | confirm, complete, or cancel a booking; accept, complete, or cancel an order; publish offerings, availability and promotions | edit a review; dismiss a report against itself |
| Platform moderator | uphold or dismiss a reported review | delete a review outright |

## 2. Entity map

```
ServiceCatalog / HealthcarePackage        what can be offered at all
        │
        └── ServiceOffering               an organisation's actual offer at a facility
                 ├── OfferingAvailability  capacity windows (what "availability" means)
                 ├── Booking               requested → confirmed → completed | cancelled | no_show
                 └── AccessOrder           draft → placed → accepted → completed | cancelled
                          └── FulfillmentEvent   what actually happened, as a fact
        Reservation       a held slot with a lifetime (held → used | released)
        Promotion         a price rule, never a clinical claim
        Listing           a published presence in the directory
        Review            published → reported → upheld | dismissed
```

## 3. What the API already serves

40 routes in `routes/modules/healthcare-access.php`, and they are lifecycle routes rather
than plain CRUD — the sign that a state machine was intended:

| Group | Routes | Verbs |
|---|---|---|
| Service catalog | 4 | index, show, store, update |
| Healthcare packages | 4 | index, show, store, update |
| Offerings | 4 | index, show, store, update |
| Bookings | 7 | index, show, store, **confirm, complete, cancel, no-show** |
| Orders | 7 | index, show, store, **place, accept, complete, cancel** |
| Reservations | 5 | index, show, store, **use, release** |
| Reviews | 6 | index, show, store, **report, uphold, dismiss** |
| Fulfilment | 3 | index, show, store |
| Listings | 4 | index, show, store, update |
| Promotions | 4 | index, show, store, update |
| Availability | 4 | index, show, store, update |

The separation is deliberate and correct: a **Booking** is a commitment between a person
and an organisation; a **Reservation** is a held slot with a lifetime; an
**Availability** window is capacity, not a promise. Collapsing any two into one table is
how marketplaces end up double-booking.

`ReviewController::index()` accepts `moderationStatus` in `pending | published | rejected`,
and the adjudication verbs are `reviews/reports/{reportId}/uphold` and `/dismiss`, decided
through `DecideReviewReport` into `ReviewReportStatus::Upheld | Dismissed`.

## 4. What the public side already is

The `apps/web` discovery area is **16 pages**, and each one is API-backed, not static:

`/organizations`, `/organizations/[organizationType]`,
`/organizations/[organizationType]/[slug]`, `/professionals`, `/professionals/[profession]`,
`/professionals/[profession]/[slug]`, `/services`, `/services/[slug]`, `/specialties`,
`/specialties/[slug]`, `/tests`, `/tests/[slug]`, `/packages`, `/packages/[slug]`, `/search`.

Every list goes through a `get*` function under `features/<area>/api/` — `SpecialtyList` →
`getSpecialties()`, `ProfessionalList` → `getProfessionals()` — and professionals are
additionally gated by `VerifiedProfessionalQuery::published()`, which filters on today's
date against credential expiry.

So the *provenance* promise is implemented at the API layer and the pages are thin
projections over it. That is the right shape: the gate lives in one query, not in sixteen
page components.

## 5. Measured gaps

| # | Gap | Severity |
|---|---|---|
| **A-01** | **Review moderation has no surface.** `reviews/{id}/report`, `reports/{reportId}/uphold` and `reports/{reportId}/dismiss` are served, and the only screen that touches reviews at all is the provider's own `service-operations/reviews-view.tsx` — which reads reviews, not reports. No admin screen adjudicates a report, so the two decision routes are unreachable from the product. | **S1 — a reported review stays visible with no way to act** |
| A-02 | **End-to-end booking not verified.** The seven booking routes exist; whether a patient can go from a public listing to a submitted booking request has never been walked in a browser. | S2 — needs a walkthrough, not code |
| A-03 | **Availability is served but disclosed as non-binding nowhere.** `OfferingAvailability` exists, and the product doc's second acceptance clause — *no guaranteed availability without confirmation* — is not reflected in copy on any listing page. | S2 — copy and UI, not schema |
| A-04 | **No cache-boundary statement.** "No private patient data in public cache" has no test, no documented header policy, no TTL decision. | S2 — needs an owner decision |
| A-05 | No rating aggregate on listing pages. A marketplace without a visible trust signal loses its cheapest conversion driver. | S3 |

## 6. Acceptance for this product

1. A visitor with no session sees only published listings, services, tests and packages.
2. A professional whose credential lapsed yesterday does not appear, even though status is
   still `published` — the query, not a scheduled job, decides this.
3. A shown availability window is labelled as capacity; only a confirmed booking asserts an
   appointment.
4. A reported review can be upheld (hidden) or dismissed (restored) by a moderator.
5. A patient's record never appears in a public response, regardless of caching.
6. Negative: an unpublished listing returns 404, not an empty page; a second cancellation
   returns a conflict, not a second cancellation.

## 7. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | Review moderation queue: reported reviews, with uphold and dismiss | A-01 |
| 2 | Public availability disclosure on listing pages | A-03 |
| 3 | Walkthrough of listing → booking request → confirmation | A-02 |
| 4 | Cache-policy decision, then headers and a test | A-04 |
| 5 | Rating aggregate on listing pages | A-05 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| AC-D1 | Is a review published immediately, or only after the booking is `completed`? | A-01 queue design |
| AC-D2 | When a report is upheld, is the review hidden or kept with a warning label? | A-01 wording |
| AC-D3 | What TTL may a public listing be cached for, and may it be cached at all? | A-04 |
| AC-D4 | Does a reservation consume availability immediately, or only a confirmed booking? | A-02, double-booking risk |

Recommended defaults: **AC-D1** one review per `completed` booking only — a request is not
evidence. **AC-D2** hide, because a warning label still ranks in search. **AC-D3** 60
seconds, revalidated, never cached across a session. **AC-D4** a reservation consumes
capacity; a booking request does not.
