import type { AccountWorkspace } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

export function createPlatformWorkspacesEndpoints(transport: Transport) {
  return {
    list(): Promise<readonly AccountWorkspace[]> {
      return transport.get<readonly AccountWorkspace[]>("/api/v1/workspaces")
    },
  }
}
