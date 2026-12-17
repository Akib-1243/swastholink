# HealthcareAccess — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## ServiceCatalog

Implementation boundary: `services/api/app/Modules/HealthcareAccess/ServiceCatalog`.
Owned table definitions: service_catalog (SL-DB-122), service_offerings (SL-DB-123)

| Operation ID | Method/path                          | Purpose                           |
| ------------ | ------------------------------------ | --------------------------------- |
| SL-API-387   | `GET /api/v1/service-catalog`        | List scoped records               |
| SL-API-388   | `GET /api/v1/service-catalog/{id}`   | Read scoped record                |
| SL-API-389   | `POST /api/v1/service-catalog`       | Create authorized record/request  |
| SL-API-390   | `PATCH /api/v1/service-catalog/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## HealthcarePackages

Implementation boundary: `services/api/app/Modules/HealthcareAccess/HealthcarePackages`.
Owned table definitions: healthcare_packages (SL-DB-124), package_items (SL-DB-125)

| Operation ID | Method/path                              | Purpose                           |
| ------------ | ---------------------------------------- | --------------------------------- |
| SL-API-391   | `GET /api/v1/healthcare-packages`        | List scoped records               |
| SL-API-392   | `GET /api/v1/healthcare-packages/{id}`   | Read scoped record                |
| SL-API-393   | `POST /api/v1/healthcare-packages`       | Create authorized record/request  |
| SL-API-394   | `PATCH /api/v1/healthcare-packages/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Listings

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Listings`.
Owned table definitions: listings (SL-DB-126)

| Operation ID | Method/path                                     | Purpose                           |
| ------------ | ----------------------------------------------- | --------------------------------- |
| SL-API-395   | `GET /api/v1/healthcare-access/listings`        | List scoped records               |
| SL-API-396   | `GET /api/v1/healthcare-access/listings/{id}`   | Read scoped record                |
| SL-API-397   | `POST /api/v1/healthcare-access/listings`       | Create authorized record/request  |
| SL-API-398   | `PATCH /api/v1/healthcare-access/listings/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Offerings

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Offerings`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                      | Purpose                           |
| ------------ | ------------------------------------------------ | --------------------------------- |
| SL-API-399   | `GET /api/v1/healthcare-access/offerings`        | List scoped records               |
| SL-API-400   | `GET /api/v1/healthcare-access/offerings/{id}`   | Read scoped record                |
| SL-API-401   | `POST /api/v1/healthcare-access/offerings`       | Create authorized record/request  |
| SL-API-402   | `PATCH /api/v1/healthcare-access/offerings/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Availability

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Availability`.
Owned table definitions: offering_availability (SL-DB-127)

| Operation ID | Method/path                                         | Purpose                           |
| ------------ | --------------------------------------------------- | --------------------------------- |
| SL-API-403   | `GET /api/v1/healthcare-access/availability`        | List scoped records               |
| SL-API-404   | `GET /api/v1/healthcare-access/availability/{id}`   | Read scoped record                |
| SL-API-405   | `POST /api/v1/healthcare-access/availability`       | Create authorized record/request  |
| SL-API-406   | `PATCH /api/v1/healthcare-access/availability/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Bookings

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Bookings`.
Owned table definitions: bookings (SL-DB-128)

| Operation ID | Method/path                                             | Purpose                          |
| ------------ | ------------------------------------------------------- | -------------------------------- |
| SL-API-407   | `GET /api/v1/healthcare-access/bookings`                | List scoped records              |
| SL-API-408   | `GET /api/v1/healthcare-access/bookings/{id}`           | Read scoped record               |
| SL-API-409   | `POST /api/v1/healthcare-access/bookings`               | Create authorized record/request |
| SL-API-941   | `POST /api/v1/healthcare-access/bookings/{id}/confirm`  | Confirm: booking                 |
| SL-API-942   | `POST /api/v1/healthcare-access/bookings/{id}/complete` | Complete: booking                |
| SL-API-943   | `POST /api/v1/healthcare-access/bookings/{id}/cancel`   | Cancel: booking                  |
| SL-API-944   | `POST /api/v1/healthcare-access/bookings/{id}/no-show`  | No show: booking                 |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Reservations

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Reservations`.
Owned table definitions: reservations (SL-DB-129)

| Operation ID | Method/path                                                | Purpose                          |
| ------------ | ---------------------------------------------------------- | -------------------------------- |
| SL-API-410   | `GET /api/v1/healthcare-access/reservations`               | List scoped records              |
| SL-API-411   | `GET /api/v1/healthcare-access/reservations/{id}`          | Read scoped record               |
| SL-API-412   | `POST /api/v1/healthcare-access/reservations`              | Create authorized record/request |
| SL-API-945   | `POST /api/v1/healthcare-access/reservations/{id}/use`     | Use: reservation                 |
| SL-API-946   | `POST /api/v1/healthcare-access/reservations/{id}/release` | Release: reservation             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Orders

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Orders`.
Owned table definitions: access_orders (SL-DB-130), access_order_items (SL-DB-131)

| Operation ID | Method/path                                           | Purpose                          |
| ------------ | ----------------------------------------------------- | -------------------------------- |
| SL-API-413   | `GET /api/v1/healthcare-access/orders`                | List scoped records              |
| SL-API-414   | `GET /api/v1/healthcare-access/orders/{id}`           | Read scoped record               |
| SL-API-415   | `POST /api/v1/healthcare-access/orders`               | Create authorized record/request |
| SL-API-947   | `POST /api/v1/healthcare-access/orders/{id}/place`    | Place: access order              |
| SL-API-948   | `POST /api/v1/healthcare-access/orders/{id}/accept`   | Accept: access order             |
| SL-API-949   | `POST /api/v1/healthcare-access/orders/{id}/complete` | Complete: access order           |
| SL-API-950   | `POST /api/v1/healthcare-access/orders/{id}/cancel`   | Cancel: access order             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Fulfillment

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Fulfillment`.
Owned table definitions: fulfillment_events (SL-DB-132)

| Operation ID | Method/path                                      | Purpose                          |
| ------------ | ------------------------------------------------ | -------------------------------- |
| SL-API-416   | `GET /api/v1/healthcare-access/fulfillment`      | List scoped records              |
| SL-API-417   | `GET /api/v1/healthcare-access/fulfillment/{id}` | Read scoped record               |
| SL-API-418   | `POST /api/v1/healthcare-access/fulfillment`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Promotions

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Promotions`.
Owned table definitions: promotions (SL-DB-133)

| Operation ID | Method/path                                       | Purpose                           |
| ------------ | ------------------------------------------------- | --------------------------------- |
| SL-API-419   | `GET /api/v1/healthcare-access/promotions`        | List scoped records               |
| SL-API-420   | `GET /api/v1/healthcare-access/promotions/{id}`   | Read scoped record                |
| SL-API-421   | `POST /api/v1/healthcare-access/promotions`       | Create authorized record/request  |
| SL-API-422   | `PATCH /api/v1/healthcare-access/promotions/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Reviews

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Reviews`.
Owned table definitions: reviews (SL-DB-134), review_reports (SL-DB-268)

| Operation ID | Method/path                                                         | Purpose                          |
| ------------ | ------------------------------------------------------------------- | -------------------------------- |
| SL-API-423   | `GET /api/v1/healthcare-access/reviews`                             | List scoped records              |
| SL-API-424   | `GET /api/v1/healthcare-access/reviews/{id}`                        | Read scoped record               |
| SL-API-425   | `POST /api/v1/healthcare-access/reviews`                            | Create authorized record/request |
| SL-API-426   | `POST /api/v1/healthcare-access/reviews/{id}/report`                | {id}/report                      |
| SL-API-951   | `POST /api/v1/healthcare-access/reviews/reports/{reportId}/uphold`  | Uphold: reports                  |
| SL-API-952   | `POST /api/v1/healthcare-access/reviews/reports/{reportId}/dismiss` | Dismiss: reports                 |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Discovery

Implementation boundary: `services/api/app/Modules/HealthcareAccess/Discovery`.
Owned table definitions: No dedicated table identified; confirm projection/dependency ownership.

| Operation ID | Method/path                                                     | Purpose                                 |
| ------------ | --------------------------------------------------------------- | --------------------------------------- |
| SL-API-427   | `GET /api/v1/discovery`                                         | Read projection                         |
| SL-API-428   | `GET /api/v1/discovery/professionals`                           | professionals                           |
| SL-API-429   | `GET /api/v1/discovery/professionals/{profession}/{slug}`       | professionals/{profession}/{slug}       |
| SL-API-430   | `GET /api/v1/discovery/organizations`                           | organizations                           |
| SL-API-431   | `GET /api/v1/discovery/organizations/{organizationType}/{slug}` | organizations/{organizationType}/{slug} |
| SL-API-432   | `GET /api/v1/discovery/specialties`                             | specialties                             |
| SL-API-433   | `GET /api/v1/discovery/specialties/{slug}`                      | specialties/{slug}                      |
| SL-API-434   | `GET /api/v1/discovery/services`                                | services                                |
| SL-API-435   | `GET /api/v1/discovery/services/{slug}`                         | services/{slug}                         |
| SL-API-436   | `GET /api/v1/discovery/tests`                                   | tests                                   |
| SL-API-437   | `GET /api/v1/discovery/tests/{slug}`                            | tests/{slug}                            |
| SL-API-438   | `GET /api/v1/discovery/packages`                                | packages                                |
| SL-API-439   | `GET /api/v1/discovery/packages/{slug}`                         | packages/{slug}                         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
