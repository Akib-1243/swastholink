# SwasthoLink — Deploy Step by Step

A click-by-click order for putting SwasthoLink online with **synthetic data only**: Neon (database), Cloudflare R2 (private files), Render (Laravel API and FastAPI) and Vercel (five Next.js apps). The rules behind each step, and the release gates, are in the [deployment guide](DEPLOYMENT_GUIDE.md) and [configuration](CONFIGURATION.md). Where this page and those differ, those win.

> **Never** paste a password, key or connection string into Git, a chat, a ticket or a `NEXT_PUBLIC_*` variable. Put secrets only in the Render or Vercel secret settings, or in an ignored local `.env` file.

## What goes where

```mermaid
flowchart LR
  B[Browser] --> W["Vercel: web\nswastholink.vercel.app"]
  W -- /account --> A[Vercel: account]
  W -- /portal --> P[Vercel: portal]
  W -- /provider --> V[Vercel: provider]
  W -- /admin --> D[Vercel: admin]
  W -- /api/* --> L[Render: swastholink-api\nLaravel]
  L --> N[(Neon PostgreSQL)]
  L --> R[(Cloudflare R2\nprivate bucket)]
  L -. server only .-> F[Render: swastholink-ai\nFastAPI, disabled]
```

Patients only ever see `https://swastholink.vercel.app`. The web app forwards `/account`, `/portal`, `/provider`, `/admin` and `/api/*` to the other deployments.

**Deploy order:** Neon → R2 → Render API → database migrations → Render AI → four mounted Vercel apps → Vercel web → checks.

## Before you start

- Accounts on GitHub, Neon, Cloudflare, Render and Vercel. The repository is pushed to GitHub.
- On your own computer: Node 24, `pnpm` 10.12.1 (`corepack enable`), PHP 8.5 with Composer, and `psql`.
- A password manager, to store every value you create below.

## Step 1 — Neon database

1. In Neon, create a project for **synthetic test data only** (or use the existing isolated one). Turn on the `vector` extension if Neon asks.
2. Click **Connect**, choose the branch, turn **connection pooling off** and copy the **direct** host, for example `ep-xxxx.region.aws.neon.tech`. This is `DB_HOST`.
3. Open the **SQL Editor** as `neondb_owner` and run the whole of [`services/api/database/neon-roles.sql`](../../services/api/database/neon-roles.sql). It creates two restricted roles: `swastholink_api` for Laravel and `swastholink_ai` for FastAPI. If those roles already exist, read them first and don't reset them blindly.
4. In a `psql` session as the owner, give each role its own password. You type it; it is never saved in a file:

   ```sql
   \password swastholink_api
   \password swastholink_ai
   ```

The tables are created in Step 4, after the API is configured.

## Step 2 — Cloudflare R2 bucket

1. In Cloudflare, go to **R2 → Create bucket** and name it, for example, `swastholink-private`. Leave **public access** and **r2.dev** turned off.
2. Go to **R2 → Manage API tokens → Create API token**. Choose **Object Read & Write** and limit it to that bucket only.
3. Copy the **Access Key ID**, the **Secret Access Key** and the **S3 endpoint** `https://<account-id>.r2.cloudflarestorage.com`. The secret is shown only once.

No Worker, Wrangler or custom domain is needed. Only Laravel talks to R2.

## Step 3 — Render: Laravel API

1. On your computer, make an app key and keep it. It must never change later:

   ```powershell
   cd services/api; php artisan key:generate --show
   ```

2. In Render, go to **New → Blueprint** and pick the GitHub repository. Render reads [`render.yaml`](../../render.yaml) and proposes two services: `swastholink-api` and `swastholink-ai`.
3. Fill the secret values Render asks for (`sync: false` in the Blueprint):

   | Variable                | Value                                                          |
   | ----------------------- | -------------------------------------------------------------- |
   | `APP_KEY`               | the `base64:…` key from 3.1                                    |
   | `DB_HOST`               | Neon direct host from Step 1.2                                 |
   | `DB_PASSWORD`           | the `swastholink_api` password from Step 1.4                   |
   | `R2_ACCESS_KEY_ID`      | from Step 2.3                                                  |
   | `R2_SECRET_ACCESS_KEY`  | from Step 2.3                                                  |
   | `R2_BUCKET`                | `swastholink-private`                                                             |
   | `R2_ENDPOINT`              | `https://<account-id>.r2.cloudflarestorage.com`                                   |
   | `RESEND_API_KEY`           | Resend `re_…` API key (leave blank only if keeping email disabled -> returns 503) |
   | `MAIL_FROM_ADDRESS`        | Verified sender address (e.g. `noreply@yourdomain.com` or `onboarding@resend.dev`) |
   | `PAYMENT_WEBHOOK_SECRET`   | Random 32+ char HMAC secret for payment callbacks (leave blank until needed)      |
   | `AI_SERVICE_URL`           | the AI service URL from Step 5; leave blank until then                            |
   | `AI_SERVICE_TOKEN`         | a random string of 32+ characters, the same one used in Step 5                    |
   | `AI_HEALTH_PROBE_TOKEN`    | a different random string of 32+ characters                                       |

   Everything else is already set by the Blueprint. Don't add `DB_URL` or `SESSION_DOMAIN`, and don't change `DB_DATABASE=neondb`, `DB_USERNAME=swastholink_api`, `DB_SSLMODE=verify-full` or `AI_ENABLED=false`.

4. Deploy. When the deploy finishes, copy the service URL, for example `https://swastholink-api.onrender.com`. This is the **API origin** used in Steps 6 and 7.
5. Open `https://<api-origin>/api/health/live` and check that it answers. `/api/health/ready` passes only after Step 4.

**Email:** the Blueprint defaults to `MAIL_MAILER=resend` over HTTPS (port 443), which works on Render Free and Paid plans once `RESEND_API_KEY` and `MAIL_FROM_ADDRESS` are set (leaving `RESEND_API_KEY` blank safely returns 503 on verification and recovery). If deploying on a Paid Render plan or host with outbound port 587 open, you can alternatively use Google SMTP by setting `MAIL_MAILER=smtp`, `MAIL_SCHEME=smtp`, `MAIL_HOST=smtp.gmail.com`, `MAIL_PORT=587`, `MAIL_USERNAME`, `MAIL_PASSWORD` (16-character Google App Password), and `MAIL_FROM_ADDRESS`.

## Step 4 — Create the tables (once, from your computer)

The web service never runs migrations. You run them once, from a trusted shell, as the Neon owner.

1. In `services/api`, put the **owner** connection in your local, ignored `.env`:

   ```dotenv
   DB_CONNECTION=pgsql
   DB_HOST=<neon direct host>
   DB_PORT=5432
   DB_DATABASE=neondb
   DB_USERNAME=neondb_owner
   DB_PASSWORD=<owner password>
   DB_SSLMODE=verify-full
   ```

   On Windows, also set `DB_SSLROOTCERT` to a CA bundle file on your computer.

2. Check the target, then migrate and load the reference data (roles, specialities, catalogue). The demo account seeder refuses to run outside `APP_ENV=local`.

   ```powershell
   cd services/api; php artisan migrate:status
   ```

   ```powershell
   cd services/api; php artisan migrate --force; php artisan db:seed --force
   ```

3. Grant the runtime roles their access, from the repository root, with the owner `psql` session (`PGHOST`, `PGDATABASE`, `PGUSER`, `PGSSLMODE` set in your shell):

   ```powershell
   psql -X -v ON_ERROR_STOP=1 -v runtime_role=swastholink_api -f services/api/database/runtime-grants.sql
   ```

   ```powershell
   psql -X -v ON_ERROR_STOP=1 -f services/ai/scripts/pgvector-schema.sql
   ```

   ```powershell
   psql -X -v ON_ERROR_STOP=1 -v ai_role=swastholink_ai -f services/ai/scripts/pgvector-runtime-grants.sql
   ```

4. Connect again as `swastholink_api` (not the owner) and run the read-only check:

   ```powershell
   psql -X -v ON_ERROR_STOP=1 -f services/api/database/neon-runtime-check.sql
   ```

5. Remove the owner password from your local `.env`.
6. Check that `https://<api-origin>/api/health/ready` now passes.
7. Optional: test R2 with one throwaway object. Run this locally with the R2 values in your ignored `.env`:

   ```powershell
   cd services/api; php artisan storage:r2-check --confirm-synthetic
   ```

Repeat 4.1–4.2 (migrate only) whenever new migration files arrive. The newest at the time of writing are `2026_12_20_0018_*` and `2026_12_20_0019_add_platform_suspension_to_listings`.

## Step 5 — Render: AI service (stays off)

1. In `swastholink-ai`, set `AI_SERVICE_TOKEN` to the same value as in Step 3.3. Keep `AI_MODE=disabled`.
2. Deploy and copy its URL. Put it in the API's `AI_SERVICE_URL` and redeploy the API.
3. Check that `https://<ai-origin>/health/ready` answers. AI stays disabled until a real model and workflow are verified.

## Step 6 — Vercel: account, portal, provider and admin

Create **four** Vercel projects from the same repository, one per app. For each one, choose **Add New → Project**, import the repository, and set:

| Setting                      | Value                                                          |
| ---------------------------- | -------------------------------------------------------------- |
| Root Directory               | `apps/account`, `apps/portal`, `apps/provider` or `apps/admin` |
| Framework                    | Next.js (detected)                                             |
| Install / Build              | leave the defaults; Vercel finds the root `pnpm-lock.yaml`     |
| Node.js version              | 24.x (Project Settings → General)                              |
| System environment variables | turned on                                                      |

Environment variables, the same in all four:

| Variable              | Value                                    |
| --------------------- | ---------------------------------------- |
| `NEXT_PUBLIC_APP_URL` | `https://swastholink.vercel.app`         |
| `API_INTERNAL_URL`    | API origin from Step 3.4, without `/api` |
| `SESSION_COOKIE`      | `swastholink-session`                    |

Deploy each one and write down its production URL, for example `https://swastholink-account.vercel.app`. Each app has a fixed base path, so it opens at `…/account`, `…/portal` and so on.

## Step 7 — Vercel: web (the public site)

1. Create the fifth project with Root Directory `apps/web` and the project name `swastholink`, so it gets `swastholink.vercel.app`. If that name is taken, use your own domain and change every `swastholink.vercel.app` in this guide, in `render.yaml` and in the Render settings together.
2. Set its environment variables:

   | Variable              | Value                            |
   | --------------------- | -------------------------------- |
   | `NEXT_PUBLIC_APP_URL` | `https://swastholink.vercel.app` |
   | `API_INTERNAL_URL`    | API origin                       |
   | `SESSION_COOKIE`      | `swastholink-session`            |
   | `API_ORIGIN`          | API origin                       |
   | `ACCOUNT_ORIGIN`      | account URL from Step 6          |
   | `PORTAL_ORIGIN`       | portal URL from Step 6           |
   | `PROVIDER_ORIGIN`     | provider URL from Step 6         |
   | `ADMIN_ORIGIN`        | admin URL from Step 6            |

   Every origin is `https://host` only: no path, no trailing slash, no `localhost`. An origin you leave blank is simply not routed.

3. Deploy. Whenever you change an origin, redeploy **web**.

## Step 8 — First admin

1. Open `https://swastholink.vercel.app/account`, register with a synthetic address and verify it. Verification needs the real mail provider from Step 3.
2. From your trusted shell (owner connection, as in Step 4), run this once:

   ```powershell
   cd services/api; php artisan admin:bootstrap <that-email>
   ```

It refuses once any administrator exists, and there is no web equivalent.

## Step 9 — Check it works

| Check                                                           | Where                                       |
| --------------------------------------------------------------- | ------------------------------------------- |
| API alive and ready                                             | `/api/health/live`, `/api/health/ready`     |
| Public site, search, doctor and test pages                      | `https://swastholink.vercel.app`, `/search` |
| Sign in, sign out; the cookie is HttpOnly and Secure            | `/account`                                  |
| Patient, provider and admin pages load and refuse other roles   | `/portal`, `/provider`, `/admin`            |
| Calling the API directly on Render without a session is refused | `https://<api-origin>/api/v1/...`           |
| A document upload lands in the private bucket and is not public | Portal documents; R2 dashboard              |

The full release gate (CSRF, spoofed headers, revoked sessions, rate limits, private caching) is in the [deployment guide](DEPLOYMENT_GUIDE.md#4-vercel-native-routing). Don't put real patient data in until it passes.

## Every variable at a glance

| Variable                                                                           |       Render API       | Render AI | Vercel ×4 | Vercel web |   Secret?    |
| ---------------------------------------------------------------------------------- | :--------------------: | :-------: | :-------: | :--------: | :----------: |
| `APP_KEY`                                                                          |           ✓            |           |           |            |     yes      |
| `DB_HOST`, `DB_PASSWORD`                                                           |           ✓            |           |           |            |     yes      |
| `DB_DATABASE`, `DB_USERNAME`, `DB_SSLMODE`, `DB_SSLROOTCERT`                       |       Blueprint        |           |           |            |      no      |
| `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`                                         |           ✓            |           |           |            |     yes      |
| `R2_BUCKET`, `R2_ENDPOINT`, `DOCUMENT_DISK=r2`                                     |           ✓            |           |           |            |      no      |
| `AI_SERVICE_URL`                                                                   |           ✓            |           |           |            |      no      |
| `AI_SERVICE_TOKEN`                                                                 |           ✓            | ✓ (same)  |           |            |     yes      |
| `AI_HEALTH_PROBE_TOKEN`                                                            |           ✓            |           |           |            |     yes      |
| `RESEND_API_KEY`, `MAIL_FROM_ADDRESS` (or Google `MAIL_*` on port 587 hosts)       |           ✓            |           |           |            | api key yes  |
| `PAYMENT_WEBHOOK_SECRET`                                                           |   ✓ when gateway used  |           |           |            |     yes      |
| `APP_URL`, `ACCOUNT_APP_URL`, `CORS_ALLOWED_ORIGINS`                               |       Blueprint        |           |           |            |      no      |
| `NEXT_PUBLIC_APP_URL`                                                              |                        |           |     ✓     |     ✓      |      no      |
| `API_INTERNAL_URL`, `SESSION_COOKIE`                                               |                        |           |     ✓     |     ✓      |      no      |
| `API_ORIGIN`, `ACCOUNT_ORIGIN`, `PORTAL_ORIGIN`, `PROVIDER_ORIGIN`, `ADMIN_ORIGIN` |                        |           |           |     ✓      |      no      |

## Common problems

| What you see                                        | Likely cause                                                                                                                 |
| --------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| `/api/health/ready` fails                           | Migrations not run, wrong `DB_HOST` (pooled instead of direct), or the runtime role has no grants                            |
| `SSL` or certificate error from Laravel             | `DB_SSLMODE`/`DB_SSLROOTCERT` changed, or a `DB_URL` was added                                                               |
| Signed in, but the next page is signed out          | `SESSION_COOKIE` differs between Render and Vercel, or `SESSION_DOMAIN` is set                                               |
| `/account` or `/admin` shows 404 on the public site | That `*_ORIGIN` is blank or wrong on web, or web was not redeployed                                                          |
| Registration or recovery returns 503                | `RESEND_API_KEY` is blank (or `MAIL_MAILER=smtp` lacks host/credentials)                                                     |
| CORS error in the browser                           | The site is not on `https://swastholink.vercel.app`; change `CORS_ALLOWED_ORIGINS`, `APP_URL` and `ACCOUNT_APP_URL` together |
| First request takes ~30 seconds                     | Free Render and Neon services sleep when idle; this is expected                                                              |

## Rolling back

Redeploy the previous working Vercel and Render deployment, with its exact environment. Don't undo migrations or delete bucket objects to roll back. Restore only a verified Neon snapshot, and only into an isolated branch. See [release and rollback](DEPLOYMENT_GUIDE.md#5-release-and-rollback).
