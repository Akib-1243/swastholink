import type {
  CreateProductBatchRequest,
  ProductBatch,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/supply-chain/batches"

type BatchFilters = {
  workspaceId?: string
  productId?: string
  status?: string
  expiresBefore?: string
  search?: string
}

export function createSupplyBatchesEndpoints(transport: Transport) {
  const step = (id: string, name: string, version: number) =>
    transport.post<ProductBatch>(`${resourcePath(BASE_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    ...createResourceReader<ProductBatch, BatchFilters>(transport, BASE_PATH),

    create(body: CreateProductBatchRequest): Promise<ProductBatch> {
      return transport.post<ProductBatch>(BASE_PATH, { body })
    },

    quarantine: (id: string, version: number) =>
      step(id, "quarantine", version),
    release: (id: string, version: number) => step(id, "release", version),
  }
}
