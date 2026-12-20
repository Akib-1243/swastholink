import { clampPageSize } from "@swastholink/contracts"
import type {
  AccountOrganization,
  OffsetPage,
  OrganizationDepartment,
} from "@swastholink/contracts"
import { updateOrganizationInputSchema } from "@swastholink/contracts/schemas/platform"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

export function createPlatformOrganizationsEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  return {
    list(page = 1, perPage = 20): Promise<OffsetPage<AccountOrganization>> {
      return transport.get<OffsetPage<AccountOrganization>>(
        "/api/v1/platform/organizations",
        { query: { page, perPage: clampPageSize(perPage) } }
      )
    },

    getById(id: string): Promise<AccountOrganization> {
      return transport.get<AccountOrganization>(
        `/api/v1/platform/organizations/${encodeURIComponent(id)}`
      )
    },

    /** Creates only the organization; onboarding also adds a healthcare profile. */
    create(body: { name: string; slug: string }): Promise<AccountOrganization> {
      return csrf.withCsrf((token) =>
        transport.post<AccountOrganization>("/api/v1/platform/organizations", {
          headers: { "X-CSRF-TOKEN": token },
          body,
        })
      )
    },

    departments(id: string) {
      return transport.get<{ data: readonly OrganizationDepartment[] }>(
        `/api/v1/platform/organizations/${encodeURIComponent(id)}/departments`
      )
    },

    /** One department, read inside its own organisation. */
    department(
      id: string,
      departmentId: string
    ): Promise<OrganizationDepartment> {
      return transport.get<OrganizationDepartment>(
        `/api/v1/platform/organizations/${encodeURIComponent(id)}/departments/${encodeURIComponent(departmentId)}`
      )
    },

    createDepartment(
      id: string,
      body: { name: string; code: string }
    ): Promise<OrganizationDepartment> {
      return csrf.withCsrf((token) =>
        transport.post<OrganizationDepartment>(
          `/api/v1/platform/organizations/${encodeURIComponent(id)}/departments`,
          { headers: { "X-CSRF-TOKEN": token }, body }
        )
      )
    },

    updateDepartment(
      id: string,
      departmentId: string,
      body: Partial<Pick<OrganizationDepartment, "name" | "code" | "status">>
    ): Promise<OrganizationDepartment> {
      return csrf.withCsrf((token) =>
        transport.patch<OrganizationDepartment>(
          `/api/v1/platform/organizations/${encodeURIComponent(id)}/departments/${encodeURIComponent(departmentId)}`,
          { headers: { "X-CSRF-TOKEN": token }, body }
        )
      )
    },

    /** The caller becomes an ordinary member of every workspace they hand over. */
    transfer(
      id: string,
      userId: string,
      reasonCode: string
    ): Promise<AccountOrganization> {
      return csrf.withCsrf((token) =>
        transport.post<AccountOrganization>(
          `/api/v1/platform/organizations/${encodeURIComponent(id)}/transfer`,
          { headers: { "X-CSRF-TOKEN": token }, body: { userId, reasonCode } }
        )
      )
    },

    update(id: string, name: string): Promise<AccountOrganization> {
      const body = updateOrganizationInputSchema.parse({ name })

      return csrf.withCsrf((token) =>
        transport.patch<AccountOrganization>(
          `/api/v1/platform/organizations/${encodeURIComponent(id)}`,
          {
            headers: { "X-CSRF-TOKEN": token },
            body,
          }
        )
      )
    },
  }
}
