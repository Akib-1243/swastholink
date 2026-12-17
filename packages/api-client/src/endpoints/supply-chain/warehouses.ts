import type {
  CreateWarehouseRequest,
  UpdateWarehouseRequest,
  Warehouse,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/supply-chain/warehouses"

export function createSupplyWarehousesEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      Warehouse,
      { workspaceId?: string; status?: string; search?: string }
    >(transport, BASE_PATH),

    create(body: CreateWarehouseRequest): Promise<Warehouse> {
      return transport.post<Warehouse>(BASE_PATH, { body })
    },

    /** `status: "closed"` is refused while stock remains. */
    update(id: string, body: UpdateWarehouseRequest): Promise<Warehouse> {
      return transport.patch<Warehouse>(resourcePath(BASE_PATH, id), { body })
    },
  }
}
