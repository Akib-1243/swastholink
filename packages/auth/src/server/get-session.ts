import "server-only"
import {
  parseAccountSessionResponse,
  type AccountId,
  type AuthSession,
  type IsoTimestamp,
  type OrganizationId,
  type ParticipationSummary,
  type RoleKey,
  type UserId,
  type WorkspaceId,
  type WorkspaceMembership,
} from "@swastholink/contracts"

export interface GetSessionOptions {
  readonly cookieHeader?: string | null
  readonly apiUrl?: string | null
  readonly timeoutMs?: number
}

/**
 * Fail-closed server session resolver.
 * Forwards the incoming browser cookie header to Laravel GET /api/v1/auth/session.
 */
export async function getSession(
  options: GetSessionOptions = {}
): Promise<AuthSession | null> {
  const cookieHeader = options.cookieHeader?.trim()
  const baseUrl = (
    options.apiUrl ??
    process.env.API_INTERNAL_URL ??
    process.env.NEXT_PUBLIC_API_URL ??
    ""
  ).replace(/\/+$/, "")

  if (!cookieHeader || !baseUrl) {
    return null
  }

  try {
    const response = await fetch(`${baseUrl}/api/v1/auth/session`, {
      method: "GET",
      headers: {
        Accept: "application/json",
        Cookie: cookieHeader,
      },
      cache: "no-store",
      redirect: "error",
      signal: AbortSignal.timeout(options.timeoutMs ?? 3000),
    })

    if (!response.ok) {
      return null
    }

    const raw: unknown = await response.json()
    const parsed = parseAccountSessionResponse(raw)

    const participations: ParticipationSummary[] = parsed.participations.map(
      (p) => ({
        type:
          p.kind === "organization"
            ? "organization_member"
            : p.kind === "professional"
              ? "professional"
              : "patient",
        verified: p.status === "active" || p.status === "published",
      })
    )

    const hasPlatformAdmin = parsed.capabilities.some(
      (c) => c.scope === "platform" && c.code === "admin.enter"
    )
    if (hasPlatformAdmin) {
      participations.push({ type: "platform_admin", verified: true })
    }

    const memberships: WorkspaceMembership[] = parsed.memberships.map((m) => ({
      workspace: {
        workspaceId: m.workspaceId as WorkspaceId,
        organizationId: m.organizationId
          ? (m.organizationId as OrganizationId)
          : null,
        slug: m.workspaceId,
        name: m.workspaceName,
        kind: m.organizationId ? "organization" : "personal",
      },
      role: (m.roles[0] ?? "staff") as RoleKey,
      capabilities: parsed.capabilities
        .filter((c) => c.scope === "workspace" && c.workspaceId === m.workspaceId)
        .map((c) => c.code),
      status:
        m.status === "active"
          ? "active"
          : m.status === "invited"
            ? "invited"
            : "suspended",
    }))

    return {
      sessionId: parsed.sessionId,
      identity: {
        userId: parsed.identity.id as UserId,
        accountId: parsed.identity.id as AccountId,
        displayName: parsed.identity.name,
        email: parsed.identity.email,
        emailVerifiedAt: parsed.identity.emailVerified
          ? (new Date().toISOString() as IsoTimestamp)
          : null,
        status: parsed.identity.status,
        participations,
      },
      activeWorkspaceId: memberships[0]?.workspace.workspaceId ?? null,
      memberships,
      capabilities: parsed.capabilities.map((c) => c.code),
      assurance: "standard",
      issuedAt: new Date().toISOString() as IsoTimestamp,
      expiresAt: parsed.expiresAt,
    }
  } catch {
    return null
  }
}
