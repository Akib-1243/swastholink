# ContentManagement — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## Pages

Implementation boundary: `services/api/app/Modules/ContentManagement/Pages`.
Owned table definitions: content_pages (SL-DB-221), job_openings (SL-DB-278)

| Operation ID | Method/path                                                   | Purpose                           |
| ------------ | ------------------------------------------------------------- | --------------------------------- |
| SL-API-671   | `GET /api/v1/content-management/pages`                        | List scoped records               |
| SL-API-672   | `GET /api/v1/content-management/pages/{id}`                   | Read scoped record                |
| SL-API-673   | `POST /api/v1/content-management/pages`                       | Create authorized record/request  |
| SL-API-674   | `PATCH /api/v1/content-management/pages/{id}`                 | Update allowlisted mutable fields |
| SL-API-675   | `POST /api/v1/content-management/pages/{id}/publish`          | {id}/publish                      |
| SL-API-1048  | `POST /api/v1/content-management/pages/{id}/unpublish`        | Unpublish: page                   |
| SL-API-1049  | `GET /api/v1/content-management/pages/job-openings`           | List or read job openings         |
| SL-API-1050  | `GET /api/v1/content-management/pages/job-openings/{jobId}`   | List or read job openings         |
| SL-API-1051  | `POST /api/v1/content-management/pages/job-openings`          | Create job openings               |
| SL-API-1052  | `PATCH /api/v1/content-management/pages/job-openings/{jobId}` | Change job openings               |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Articles

Implementation boundary: `services/api/app/Modules/ContentManagement/Articles`.
Owned table definitions: articles (SL-DB-222)

| Operation ID | Method/path                                               | Purpose                           |
| ------------ | --------------------------------------------------------- | --------------------------------- |
| SL-API-676   | `GET /api/v1/content-management/articles`                 | List scoped records               |
| SL-API-677   | `GET /api/v1/content-management/articles/{id}`            | Read scoped record                |
| SL-API-678   | `POST /api/v1/content-management/articles`                | Create authorized record/request  |
| SL-API-679   | `PATCH /api/v1/content-management/articles/{id}`          | Update allowlisted mutable fields |
| SL-API-680   | `POST /api/v1/content-management/articles/{id}/publish`   | {id}/publish                      |
| SL-API-1053  | `POST /api/v1/content-management/articles/{id}/unpublish` | Unpublish: article                |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Announcements

Implementation boundary: `services/api/app/Modules/ContentManagement/Announcements`.
Owned table definitions: announcements (SL-DB-223)

| Operation ID | Method/path                                                  | Purpose                           |
| ------------ | ------------------------------------------------------------ | --------------------------------- |
| SL-API-681   | `GET /api/v1/content-management/announcements`               | List scoped records               |
| SL-API-682   | `GET /api/v1/content-management/announcements/{id}`          | Read scoped record                |
| SL-API-683   | `POST /api/v1/content-management/announcements`              | Create authorized record/request  |
| SL-API-684   | `PATCH /api/v1/content-management/announcements/{id}`        | Update allowlisted mutable fields |
| SL-API-685   | `POST /api/v1/content-management/announcements/{id}/publish` | {id}/publish                      |
| SL-API-1054  | `POST /api/v1/content-management/announcements/{id}/archive` | Archive: announcement             |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Banners

Implementation boundary: `services/api/app/Modules/ContentManagement/Banners`.
Owned table definitions: banners (SL-DB-224)

| Operation ID | Method/path                                     | Purpose                           |
| ------------ | ----------------------------------------------- | --------------------------------- |
| SL-API-686   | `GET /api/v1/content-management/banners`        | List scoped records               |
| SL-API-687   | `GET /api/v1/content-management/banners/{id}`   | Read scoped record                |
| SL-API-688   | `POST /api/v1/content-management/banners`       | Create authorized record/request  |
| SL-API-689   | `PATCH /api/v1/content-management/banners/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FeaturedContent

Implementation boundary: `services/api/app/Modules/ContentManagement/FeaturedContent`.
Owned table definitions: featured_content (SL-DB-225)

| Operation ID | Method/path                                              | Purpose                           |
| ------------ | -------------------------------------------------------- | --------------------------------- |
| SL-API-690   | `GET /api/v1/content-management/featured-content`        | List scoped records               |
| SL-API-691   | `GET /api/v1/content-management/featured-content/{id}`   | Read scoped record                |
| SL-API-692   | `POST /api/v1/content-management/featured-content`       | Create authorized record/request  |
| SL-API-693   | `PATCH /api/v1/content-management/featured-content/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Media

Implementation boundary: `services/api/app/Modules/ContentManagement/Media`.
Owned table definitions: media_assets (SL-DB-226)

| Operation ID | Method/path                                          | Purpose                          |
| ------------ | ---------------------------------------------------- | -------------------------------- |
| SL-API-694   | `GET /api/v1/content-management/media`               | List scoped records              |
| SL-API-695   | `GET /api/v1/content-management/media/{id}`          | Read scoped record               |
| SL-API-696   | `POST /api/v1/content-management/media`              | Create authorized record/request |
| SL-API-1055  | `POST /api/v1/content-management/media/{id}/archive` | Archive: media file              |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## SEO

Implementation boundary: `services/api/app/Modules/ContentManagement/SEO`.
Owned table definitions: seo_metadata (SL-DB-227)

| Operation ID | Method/path                                 | Purpose                           |
| ------------ | ------------------------------------------- | --------------------------------- |
| SL-API-697   | `GET /api/v1/content-management/seo`        | List scoped records               |
| SL-API-698   | `GET /api/v1/content-management/seo/{id}`   | Read scoped record                |
| SL-API-699   | `POST /api/v1/content-management/seo`       | Create authorized record/request  |
| SL-API-700   | `PATCH /api/v1/content-management/seo/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
