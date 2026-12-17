import type {
  AdministrativeAreaLevel,
  MasterDataEntry,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/platform/master-data"

export type CreateMasterDataEntryPayload = {
  readonly namespace: string
  readonly code: string
  readonly display: string
  readonly displayBn?: string | null
  readonly release: string
}

export type UpdateMasterDataEntryPayload = {
  readonly namespace?: string
  readonly code?: string
  readonly display?: string
  readonly displayBn?: string | null
  readonly release?: string
  readonly status?: MasterDataEntry["status"]
  /** The version the caller read. A stale version is refused with 409. */
  readonly version: number
}

export function createPlatformMasterDataEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      MasterDataEntry,
      {
        namespace: string
        search?: string
        status?: MasterDataEntry["status"]
        level?: AdministrativeAreaLevel
        parentId?: string
      }
    >(transport, BASE_PATH),

    create(body: CreateMasterDataEntryPayload): Promise<MasterDataEntry> {
      return transport.post<MasterDataEntry>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: UpdateMasterDataEntryPayload
    ): Promise<MasterDataEntry> {
      return transport.patch<MasterDataEntry>(resourcePath(BASE_PATH, id), {
        body,
      })
    },
  }
}
