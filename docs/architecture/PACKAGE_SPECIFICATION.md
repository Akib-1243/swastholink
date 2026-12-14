# SwasthoLink — Package Specification

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Package ownership and exports

| Package                  | Public boundary                                          | Runtime internal dependencies     |
| ------------------------ | -------------------------------------------------------- | --------------------------------- |
| ui                       | primitives, styles, tokens                               | none required                     |
| contracts                | DTOs, schemas, OpenAPI generated types                   | none                              |
| api-client               | createApiClient, browser/server entry points             | contracts                         |
| auth                     | session helpers, safe redirects, guards                  | contracts, api-client if required |
| permissions              | scoped capability checks                                 | contracts                         |
| config/typescript-config | base.json, nextjs.json, library.json, react-library.json | none                              |
| config/eslint-config     | base, nextjs, react                                      | none                              |

`config` is a grouping directory, not a package. Workspace globs include apps/_, packages/_ and packages/config/*. Keep engineering configuration in devDependencies. Never import app code from a shared package. No circular dependencies. No separate locale/i18n/developer/n8n packages.

## Recommended internal structure

```text
ui/src/{components,forms,navigation,data-display,feedback,layouts,icons,hooks,lib,tokens,styles}
api-client/src/{client.ts,config.ts,transport,endpoints,errors,utils,browser,server,index.ts}
contracts/src/{common,schemas,types,generated,index.ts}
auth/src/{identity,session,guards,redirects,server,client,index.ts}
permissions/src/{roles,capabilities,helpers,components,index.ts}
```

Create files on demand. Endpoint folders mirror 13 API domains; no empty wrapper merely to match a module. Validate data at trust boundaries. Use native fetch, AbortSignal, bounded timeout, explicit error normalization, injected request-scoped credentials. Never store credentials in singleton. Server-only modules must not be reachable from root browser exports. Keep TanStack Query keys/cache in app feature layer. Optional frontend services orchestrate actual multi-step workflows, not duplicate endpoint wrappers. Filters/sort/page serialize allowlisted values; database sorting is Laravel's job.

## Verification

Check package manifests, exports, dependency declarations, TS resolution, Next transpilation, isolated browser/server builds, negative import test, no circular graph, runtime contract errors, expired session and wrong workspace denial. Domain DTOs follow actual approved routes, not table columns. Current implemented coverage is limited; see IMPLEMENTATION_STATUS.

## D03 — dependency boundaries

Preserve six directories and seven workspace packages. Contracts are shared types/schemas; api-client owns transport; auth may consume api-client, not the reverse; permissions are presentation hints; ui must not import apps or secret-bearing server modules. Config groups independent TS and ESLint packages. Verify actual manifests/exports and acyclic graph before modifying code.

## v1.1 engineering alignment

Follow the [F01–F12 gate register](../../README.md) and approved D01–D20 baseline. Preserve the existing specification above, including all feature, route, schema and design boundaries. Reconcile actual consumers and contracts before changes; unresolved compatibility is a blocker, not authority to expand scope. No implementation evidence is asserted by this refinement.
