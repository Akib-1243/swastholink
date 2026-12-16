import type {
  WorkspaceSetting,
  WorkspaceSettingKey,
  WorkspaceSettingValues,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/platform/configuration"

export function createPlatformConfigurationEndpoints(transport: Transport) {
  return {
    ...createResourceReader<WorkspaceSetting, { workspaceId?: string }>(
      transport,
      BASE_PATH
    ),

    create<TKey extends WorkspaceSettingKey>(body: {
      workspaceId: string
      settingKey: TKey
      value: WorkspaceSettingValues[TKey]
    }): Promise<WorkspaceSetting<TKey>> {
      return transport.post<WorkspaceSetting<TKey>>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: { value: WorkspaceSetting["value"]; version: number }
    ): Promise<WorkspaceSetting> {
      return transport.patch<WorkspaceSetting>(resourcePath(BASE_PATH, id), {
        body,
      })
    },
  }
}
