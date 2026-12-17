import type {
  AdministrativeAreaLevel,
  MasterDataEntry,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/platform/master-data"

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
  }
}
