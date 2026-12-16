import type { DirectoryEntry, DirectoryEntryKind } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/healthcare-network/healthcare-directory"

export function createNetworkDirectoryEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      DirectoryEntry,
      { search?: string; kind?: DirectoryEntryKind; type?: string }
    >(transport, BASE_PATH),
  }
}
