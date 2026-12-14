# SwasthoLink — Coding Standards

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Conventions

TypeScript strict, kebab-case files, PascalCase React components, camelCase functions; PHP PSR-4 namespaces and PascalCase classes; Python snake_case and explicit types. Use existing lint/format rules and locked dependencies. Prefer named exports; selective index.ts only, no broad server-only barrels. Feature import direction app -> feature -> shared; no app-to-app imports. Avoid duplicating contracts and HTTP transport. Use server components for reads when appropriate, client only for interaction. Never trust client role/workspace. No `any` or type assertion to bypass validation.

## Backend

Thin controller, FormRequest validation, policy, service/action for transaction, query for filtering, resource DTO. Use Eloquent scoped queries and parameterized bindings; no arbitrary sort column. Model fillable explicit; status transitions methods not mass assignment. Migrations reversible where safe, preserve clinical history. FastAPI routers validate Pydantic schemas, feature services orchestrate adapter, structured errors, timeouts. No direct database mutation by AI.

## Review checklist

Small vertical-slice PR; route/contract/schema changes linked; tests for success and denial; no secret/PHI/logs; no unused scaffolds or duplicate files; no fake implementation; update status and ADR. Use conventional commit style if team agrees. Commands and tooling in DEVELOPMENT_GUIDE. Never delete unrelated source to match proposed tree; inventory first.

## Application of this guideline

For a documentation-only task, the vertical-slice implementation sequence does not apply. Preserve source filenames and all registry entries; report discrepancies rather than generating replacement scaffolds.

## D03–D05/D10 — approved engineering refinements

Keep existing module and package names and exports; use native Laravel layering and Next feature-oriented components without empty folders or blanket abstractions. Verify import graph, lockfiles and server/client exports. Preserve exact wire contracts and route inventory. No extra CRUD, no duplicate client, no client-only authorization, no hidden fallback authentication. Apply mount compatibility without double prefixes.

## v1.1 engineering alignment

Follow the [F01–F12 gate register](../../README.md) and approved D01–D20 baseline. Preserve the existing specification above, including all feature, route, schema and design boundaries. Reconcile actual consumers and contracts before changes; unresolved compatibility is a blocker, not authority to expand scope. No implementation evidence is asserted by this refinement.
