import type {
  AccountIdentity,
  AccountMembershipItem,
  AccountOrganization,
  AccountRoleAssignment,
  AccountWorkspace,
  OffsetPage,
  OrganizationDirectoryDetails,
  OrganizationDirectoryItem,
  WorkspaceInvitation,
} from "@swastholink/contracts"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

type Transition = "suspend" | "restore"
type Reason =
  | "policy_violation"
  | "security_review"
  | "user_request"
  | "resolved"
  | "cleanup"
  | "role_change"
  | "administrative"
interface DirectoryFilters {
  readonly search?: string
  readonly status?: string
}
type AccountResult = { data: AccountIdentity }
type Accepted = { status: "accepted" }

export function createGovernanceEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  const path = (id: string) => encodeURIComponent(id)
  function post<T>(route: string, body: unknown, idempotencyKey?: string) {
    return csrf.withCsrf((token) =>
      transport.post<T>("/api/v1/" + route, {
        body,
        headers: { "X-CSRF-TOKEN": token },
        ...(idempotencyKey ? { idempotencyKey } : {}),
      })
    )
  }
  return {
    accounts: (page = 1, filters: DirectoryFilters = {}) =>
      transport.get<OffsetPage<AccountIdentity>>("/api/v1/identity/accounts", {
        query: { page, q: filters.search, status: filters.status },
      }),
    accountRoles: (id: string) =>
      transport.get<{ data: readonly AccountRoleAssignment[] }>(
        "/api/v1/authorization/accounts/" + path(id) + "/roles"
      ),
    organizations: (page = 1, filters: DirectoryFilters = {}) =>
      transport.get<OffsetPage<OrganizationDirectoryItem>>(
        "/api/v1/platform/organization-directory",
        { query: { page, q: filters.search, status: filters.status } }
      ),
    organization: (id: string) =>
      transport.get<OrganizationDirectoryDetails>(
        "/api/v1/platform/organization-directory/" + path(id)
      ),
    invitations: (workspaceId: string, page = 1) =>
      transport.get<OffsetPage<WorkspaceInvitation>>(
        "/api/v1/memberships/invitations",
        { query: { workspaceId, page } }
      ),
    account: (id: string) =>
      transport.get<AccountResult>("/api/v1/identity/accounts/" + path(id)),
    changeAccount: (id: string, action: Transition, reasonCode: Reason) =>
      post<AccountResult>("identity/accounts/" + path(id) + "/" + action, {
        reasonCode,
      }),
    changeRole: (
      id: string,
      action: "grant" | "revoke",
      roleCode: string,
      workspaceId?: string
    ) =>
      post<void>("authorization/accounts/" + path(id) + "/roles/" + action, {
        roleCode,
        workspaceId,
      }),
    changeEmail: (email: string) =>
      post<Accepted>("auth/email/change", { email }),
    async confirmEmail(token: string) {
      const result = await post<{ status: "ok" }>("auth/email/change/confirm", {
        token,
      })
      csrf.clear()
      return result
    },
    changeOrganization: (id: string, action: Transition, reasonCode: Reason) =>
      post<AccountOrganization>(
        "platform/organizations/" + path(id) + "/" + action,
        { reasonCode }
      ),
    createWorkspace: (
      organizationId: string,
      name: string,
      key: string = crypto.randomUUID()
    ) =>
      post<AccountWorkspace>(
        "platform/organizations/" + path(organizationId) + "/workspaces",
        { name },
        key
      ),
    changeWorkspace: (id: string, action: Transition, reasonCode: Reason) =>
      post<AccountWorkspace>("workspaces/" + path(id) + "/" + action, {
        reasonCode,
      }),
    members: (workspaceId: string, page = 1) =>
      transport.get<OffsetPage<AccountMembershipItem>>("/api/v1/memberships", {
        query: { workspaceId, page },
      }),
    changeMembership: (
      id: string,
      action: "suspend" | "reactivate" | "leave",
      reasonCode: Reason
    ) =>
      post<AccountMembershipItem>("memberships/" + path(id) + "/" + action, {
        reasonCode,
      }),
    invite: (workspaceId: string, email: string) =>
      post<Accepted & { id: string }>("memberships/invitations", {
        workspaceId,
        email,
      }),
    revokeInvitation: (id: string) =>
      post<void>("memberships/invitations/" + path(id) + "/revoke", {}),
    acceptInvitation: (token: string) =>
      post<AccountMembershipItem>("memberships/invitations/accept", { token }),
  }
}
