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

import { AuthError } from "../errors"
import {
  serverRequestContext,
  type ServerRequestOptions,
} from "./request-context"
import { isSessionExpired } from "../session/expiration"

export interface GetSessionOptions extends ServerRequestOptions {
  readonly timeoutMs?: number
}

export async function getSession(
  options: GetSessionOptions = {}
): Promise<AuthSession | null> {
  if (!options.cookieHeader || !options.apiUrl) return null
  try {
    const { origin, headers } = serverRequestContext(options)
    if (!headers.Cookie) return null
    const response = await fetch(`${origin}/api/v1/auth/session`, {
      method: "GET",
      headers: {
        Accept: "application/json",
        ...headers,
      },
      cache: "no-store",
      redirect: "error",
      signal: AbortSignal.timeout(options.timeoutMs ?? 3000),
    })

    if (response.status === 401 || response.status === 403) return null
    if (!response.ok)
      throw new AuthError(
        "SESSION_UNAVAILABLE",
        "Session service is unavailable."
      )

    const raw: unknown = await response.json()
    const parsed = parseAccountSessionResponse(raw)
    if (parsed.identity.status !== "active" || isSessionExpired(parsed))
      return null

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
        .filter(
          (c) => c.scope === "workspace" && c.workspaceId === m.workspaceId
        )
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
      activeWorkspaceId: null,
      memberships,
      capabilities: parsed.capabilities
        .filter((c) => c.scope === "platform")
        .map((c) => c.code),
      assurance: "standard",
      issuedAt: new Date().toISOString() as IsoTimestamp,
      expiresAt: parsed.expiresAt,
    }
  } catch (error) {
    if (error instanceof AuthError) throw error
    if (
      error instanceof TypeError ||
      error instanceof DOMException ||
      error instanceof SyntaxError
    ) {
      throw new AuthError(
        "SESSION_UNAVAILABLE",
        "Session service is unavailable."
      )
    }
    return null
  }
}
