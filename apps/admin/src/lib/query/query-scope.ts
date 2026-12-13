export type QueryScope = Readonly<{
  actorId: string
  authorizationContextId: string
  productScope: string | null
  organizationScope: string | null
}>
export function adminQueryScope(s: QueryScope) {
  return [
    "admin",
    s.actorId,
    s.authorizationContextId,
    s.productScope,
    s.organizationScope,
  ] as const
}
