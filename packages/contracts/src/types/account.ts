import { z } from "zod"
import type { IsoTimestamp } from "../common/timestamps"

export type AccountParticipationKind =
  "patient" | "professional" | "organization"

export interface AccountIdentity {
  readonly id: string
  readonly name: string
  readonly email: string
  readonly emailVerified: boolean
  readonly status: "active" | "suspended" | "closed"
}

export interface AccountParticipation {
  readonly id: string
  readonly kind: AccountParticipationKind
  readonly status: string
  readonly workspaceId?: string
}

export interface AccountMembershipSummary {
  readonly id: string
  readonly workspaceId: string
  readonly workspaceName: string
  readonly organizationId: string | null
  readonly status: string
  readonly roles: readonly string[]
}

export interface AccountCapability {
  readonly code: string
  readonly scope: "platform" | "workspace"
  readonly workspaceId?: string
}

export interface AccountSessionResponse {
  readonly sessionId: string
  readonly identity: AccountIdentity
  readonly participations: readonly AccountParticipation[]
  readonly memberships: readonly AccountMembershipSummary[]
  readonly capabilities: readonly AccountCapability[]
  readonly expiresAt: IsoTimestamp
}

export interface AccountOrganization {
  readonly id: string
  readonly name: string
  readonly slug: string
  readonly status: string
}

/** The platform administrator's view of any organization. */
export interface OrganizationDirectoryItem extends AccountOrganization {
  readonly organizationType: string | null
  readonly verificationStatus: string | null
  readonly workspaceCount: number
  readonly createdAt: string | null
}

export interface OrganizationDirectoryDetails extends OrganizationDirectoryItem {
  readonly workspaces: readonly {
    readonly id: string
    readonly name: string
    readonly status: string
  }[]
}

export interface AccountRoleAssignment {
  readonly roleCode: string
  readonly roleName: string
  readonly scope: "platform" | "workspace"
  readonly workspaceId: string | null
  readonly workspaceName: string | null
}

/** A browser and operating system the account has signed in from. */
export interface AccountDevice {
  readonly id: string
  readonly label: string
  readonly trustStatus: "trusted" | "untrusted" | "revoked"
  readonly firstSeenAt: string | null
  readonly lastSeenAt: string
  readonly isCurrent: boolean
}

/** A message for one account: a reminder, a result, or a change. */
export interface AccountNotification {
  readonly id: string
  readonly category: string
  readonly title: string
  readonly body: string
  readonly actionUrl: string | null
  readonly readAt: string | null
  readonly createdAt: string | null
}

export interface AccountPerson extends AccountIdentity {
  readonly createdAt: string | null
}

/** A file sent along with a message. */
export interface MessageAttachment {
  readonly id: string
  readonly fileName: string
  readonly mediaType: string | null
  readonly sizeBytes: number | null
}

/** One message in a thread. */
export interface AccountMessage {
  readonly id: string
  readonly version: number
  readonly threadId: string
  readonly senderUserId: string
  readonly body: string
  readonly sentAt: string | null
  readonly attachments: readonly MessageAttachment[]
}

/** A conversation between the account and somebody else. */
export interface MessageThread {
  readonly id: string
  readonly version: number
  readonly patientId: string | null
  readonly workspaceId: string | null
  readonly subject: string
  readonly status: string
  readonly lastMessageAt: string | null
  readonly createdAt: string | null
}

/** One thread together with the people on it and the messages sent. */
export interface MessageThreadDetails {
  readonly thread: MessageThread
  readonly participants: readonly {
    readonly id: string
    readonly name: string
  }[]
  readonly messages: readonly AccountMessage[]
  readonly unreadCount: number
}

export interface AccountPersonDetails extends AccountPerson {
  readonly participations: readonly string[]
  readonly possibleDuplicates: readonly AccountPerson[]
}

export interface RolePermissionCatalogue {
  readonly roles: readonly {
    readonly id: string
    readonly code: string
    readonly name: string
    readonly scope: "platform" | "workspace"
    readonly capabilities: readonly string[]
  }[]
  readonly permissions: readonly {
    readonly id: string
    readonly code: string
    readonly description: string
  }[]
}

interface TimeLimitedAccess {
  readonly id: string
  readonly workspaceId: string
  readonly userId: string
  readonly userName: string | null
  readonly reasonCode: string
  readonly status: "active" | "expired" | "revoked"
  readonly expiresAt: string
  readonly createdAt: string | null
}

export interface TemporaryAccess extends TimeLimitedAccess {
  readonly capabilityCode: string
}

export type EmergencyAccess = TimeLimitedAccess

export interface OrganizationDepartment {
  readonly id: string
  readonly organizationId: string
  readonly name: string
  readonly code: string
  readonly status: "active" | "inactive"
}

export interface WorkspaceOperatingStructure {
  readonly organization: AccountOrganization | null
  readonly workspaces: readonly {
    readonly id: string
    readonly name: string
    readonly status: string
    readonly memberCount: number
    readonly isCurrent: boolean
  }[]
  readonly departments: readonly OrganizationDepartment[]
}

export interface AuditLogEntry extends AccountAuditSummary {
  readonly workspaceId: string | null
  readonly correlationId: string
}

/** `content` is CSV text. */
export interface AuditExport {
  readonly filename: string
  readonly count: number
  readonly content: string
}

/** The invited address is stored only as a digest, so the API cannot return it. */
export interface WorkspaceInvitation {
  readonly id: string
  readonly workspaceId: string
  readonly invitedBy: string | null
  readonly status: "open" | "accepted" | "revoked" | "expired"
  readonly createdAt: string | null
  readonly expiresAt: string
  readonly acceptedAt: string | null
  readonly revokedAt: string | null
}

export interface AccountWorkspace {
  readonly id: string
  readonly name: string
  readonly status: string
  readonly organizationId: string | null
}

export interface AccountMembershipItem {
  readonly organizationId?: string | null
  readonly id: string
  readonly workspaceId: string
  readonly workspaceName: string
  readonly userId: string
  readonly status: string
  readonly roles: readonly string[]
}

/** Reason codes the API accepts when a reviewer decides a verification request. */
export type VerificationApprovalReason = "verified_synthetic"
export type VerificationRejectionReason =
  | "incomplete"
  | "invalid_document"
  | "duplicate"
  | "expired"
  | "policy_violation"

export const verificationRejectionReasonLabels: Record<
  VerificationRejectionReason,
  string
> = {
  incomplete: "Incomplete",
  invalid_document: "Invalid document",
  duplicate: "Duplicate",
  expired: "Expired",
  policy_violation: "Policy violation",
}

export interface VerificationCredential {
  readonly issuer: string
  readonly credentialType: string
  readonly identifier: string
}

export interface AccountVerificationRequest {
  readonly id: string
  readonly subjectType: "professional" | "organization"
  readonly subjectId: string
  readonly subjectName: string
  /** Profession code or organization type. */
  readonly subjectCategory: string | null
  /** Current standing, which can differ from this request's own decision. */
  readonly subjectVerified: boolean
  readonly credential: VerificationCredential | null
  readonly requestedByMe: boolean
  readonly professionalCredentialId: string | null
  readonly status: "draft" | "submitted" | "approved" | "rejected"
  readonly reasonCode: string | null
  readonly decisionAt: string | null
  readonly createdAt: string | null
}

export interface AccountSessionSummary {
  readonly revocationHandle: string
  readonly deviceLabel: string
  readonly lastActiveAt: string
  readonly isCurrent: boolean
}

export interface AccountAuditSummary {
  readonly id: string
  readonly action: string
  readonly outcome: string
  readonly occurredAt: string
  readonly reasonCode: string | null
  readonly targetType?: string
  readonly targetId?: string | null
}

export interface OffsetPageMeta {
  readonly page: number
  readonly perPage: number
  readonly total: number
}

export interface OffsetPage<T> {
  readonly data: readonly T[]
  readonly meta: OffsetPageMeta
}

// Preserve Laravel's existing camelCase response, including capability scope.
const id = z.string().trim().min(1)
const accountSession = z.object({
  sessionId: id,
  expiresAt: z.iso.datetime({ offset: true }),
  identity: z.object({
    id,
    name: z.string(),
    email: z.string(),
    emailVerified: z.boolean(),
    status: z.enum(["active", "suspended", "closed"]),
  }),
  participations: z.array(
    z.object({
      id,
      kind: z.enum(["patient", "professional", "organization"]),
      status: z.string(),
      workspaceId: id.optional(),
    })
  ),
  memberships: z.array(
    z.object({
      id,
      workspaceId: id,
      workspaceName: z.string(),
      organizationId: id.nullable(),
      status: z.string(),
      roles: z.array(id),
    })
  ),
  capabilities: z.array(
    z.discriminatedUnion("scope", [
      z.object({
        scope: z.literal("platform"),
        code: id,
        workspaceId: z.never().optional(),
      }),
      z.object({ scope: z.literal("workspace"), code: id, workspaceId: id }),
    ])
  ),
})

export function parseAccountSessionResponse(
  payload: unknown
): AccountSessionResponse {
  const parsed = accountSession.safeParse(payload)
  if (!parsed.success) throw new Error("Invalid account session payload")
  return parsed.data
}

const mfaChallenge = z.object({
  status: z.literal("mfa_required"),
  methods: z.array(z.string()),
  expiresAt: z.string(),
})

/** Sign-in answers either a session or, when two-step verification is on, the challenge to complete it. */
export function parseLoginResponse(
  payload: unknown
): AccountSessionResponse | MfaChallenge {
  if (
    typeof payload === "object" &&
    payload !== null &&
    (payload as { readonly status?: unknown }).status === "mfa_required"
  ) {
    const parsed = mfaChallenge.safeParse(payload)
    if (!parsed.success) throw new Error("Invalid MFA challenge payload")
    return parsed.data
  }
  return parseAccountSessionResponse(payload)
}

/** Authenticator-app two-factor authentication (gap G-22). */
export interface MfaStatus {
  readonly enabled: boolean
  readonly confirmedAt: IsoTimestamp | null
  readonly recoveryCodesRemaining: number
}

export interface MfaSetup {
  readonly secret: string
  readonly otpauthUri: string
}

export interface MfaConfirmation {
  readonly confirmedAt: IsoTimestamp
  readonly recoveryCodes: readonly string[]
}

export interface MfaRecoveryCodes {
  readonly recoveryCodes: readonly string[]
}

/** What a sign-in answers when a verification code is still needed (HTTP 202). */
export interface MfaChallenge {
  readonly status: "mfa_required"
  readonly methods: readonly string[]
  readonly expiresAt: IsoTimestamp
}
