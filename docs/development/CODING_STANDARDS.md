# SwasthoLink — Coding Standards

**Status:** Specification; implementation and release evidence are tracked separately.

## Conventions

TypeScript strict, kebab-case files, PascalCase React components, camelCase functions; PHP PSR-4 namespaces and PascalCase classes; Python snake_case and explicit types. Use existing lint/format rules and locked dependencies. Prefer named exports; selective index.ts only, no broad server-only barrels. Feature import direction app -> feature -> shared; no app-to-app imports. In a feature, only `api/` calls the API client, `hooks/` holds state, `components/` renders, and `index.ts` is the only file another feature or a page imports. `page.tsx` holds the access check, `Container`, `PageHeader` and the feature component; move the header into the feature only when it needs loaded data or state. Give a component its own file when it is reused, has its own state or submit action, or shows one item of a list; otherwise keep it in its parent. Add `schemas/`, `types/` or `utils/` only when a file needs them. Use plain file names there, such as `types/credentials.ts`. Avoid duplicating contracts and HTTP transport. A page never calls the API: the feature's main component loads through its hook, or through `api/` when it is a server component, and passes data down to cards and rows, which only show it. Load the session and workspace in the layout, one record the whole page needs in the page, and an independent read-only block in its own server component inside `Suspense`. Use a client component with a hook when the data changes while the user is on the page (search, filter, paging, reload). A page that needs a specific permission checks it itself, because a layout may not run again on navigation. Name components by what they show: `...List` for many, `...Card` or `...Row` for one item, `...Form` for a submit, `...Details` for one record. `tests/integration/frontend-structure.test.mjs` and `PlatformBoundaryTest` enforce the import rules. Never trust client role/workspace. No `any` or type assertion to bypass validation.

## Backend

Thin controller, FormRequest validation, policy, service/action for transaction, query for filtering, resource DTO. Use Eloquent scoped queries and parameterized bindings; no arbitrary sort column. Model fillable explicit; status transitions methods not mass assignment. Migrations reversible where safe, preserve clinical history. FastAPI routers validate Pydantic schemas, feature services orchestrate adapter, structured errors, timeouts. No direct database mutation by AI.

## Review checklist

Small vertical-slice PR; route/contract/schema changes linked; tests for success and denial; no secret/PHI/logs; no unused scaffolds or duplicate files; no fake implementation; update status and ADR. Use conventional commit style if team agrees. Commands and tooling in DEVELOPMENT_GUIDE. Never delete unrelated source to match proposed tree; inventory first.

## Application of this guideline

For a documentation-only task, the vertical-slice implementation sequence does not apply. Preserve source filenames and all registry entries; report discrepancies rather than generating replacement scaffolds.

## D03–D05/D10 — approved engineering refinements

Keep existing module and package names and exports; use native Laravel layering and Next feature-oriented components without empty folders or blanket abstractions. Verify import graph, lockfiles and server/client exports. Preserve exact wire contracts and route inventory. No extra CRUD, no duplicate client, no client-only authorization, no hidden fallback authentication. Apply mount compatibility without double prefixes.
