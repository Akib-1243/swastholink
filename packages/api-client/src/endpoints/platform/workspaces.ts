import type {
  AccountWorkspace,
  WorkspaceOperatingStructure,
} from "@swastholink/contracts"
import { updateWorkspaceInputSchema } from "@swastholink/contracts/schemas/platform"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

export function createPlatformWorkspacesEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  return {
    list(): Promise<readonly AccountWorkspace[]> {
      return transport.get<readonly AccountWorkspace[]>("/api/v1/workspaces")
    },

    getById(id: string): Promise<AccountWorkspace> {
      return transport.get<AccountWorkspace>(
        `/api/v1/workspaces/${encodeURIComponent(id)}`
      )
    },

    operatingStructure(id: string): Promise<WorkspaceOperatingStructure> {
      return transport.get<WorkspaceOperatingStructure>(
        `/api/v1/workspaces/${encodeURIComponent(id)}/operating-structure`
      )
    },

    update(id: string, name: string): Promise<AccountWorkspace> {
      const body = updateWorkspaceInputSchema.parse({ name })

      return csrf.withCsrf((token) =>
        transport.patch<AccountWorkspace>(
          `/api/v1/workspaces/${encodeURIComponent(id)}`,
          {
            headers: { "X-CSRF-TOKEN": token },
            body,
          }
        )
      )
    },
  }
}
