import type {
  CreateStockCountRequest,
  CreateStockMovementRequest,
  StockBalance,
  StockBalanceDetail,
  StockCount,
  StockMovement,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/supply-chain/inventory"
const COUNTS_PATH = `${BASE_PATH}/counts`

type InventoryFilters = {
  workspaceId?: string
  warehouseId?: string
  productId?: string
  expiresBefore?: string
}

type CountFilters = {
  workspaceId?: string
  warehouseId?: string
  status?: string
}

export function createSupplyInventoryEndpoints(transport: Transport) {
  const step = (id: string, name: string, version: number) =>
    transport.post<StockCount>(`${resourcePath(COUNTS_PATH, id)}/${name}`, {
      body: { version },
    })

  return {
    /** The amount of each batch in each warehouse. */
    list: createResourceReader<StockBalance, InventoryFilters>(
      transport,
      BASE_PATH
    ).list,

    getById(id: string): Promise<StockBalanceDetail> {
      return transport.get<StockBalanceDetail>(resourcePath(BASE_PATH, id))
    },

    /** Receives, corrects or disposes of stock. */
    recordMovement(body: CreateStockMovementRequest): Promise<StockMovement> {
      return transport.post<StockMovement>(BASE_PATH, { body })
    },

    listCounts: createResourceReader<StockCount, CountFilters>(
      transport,
      COUNTS_PATH
    ).list,

    createCount(body: CreateStockCountRequest): Promise<StockCount> {
      return transport.post<StockCount>(COUNTS_PATH, { body })
    },

    submitCount: (id: string, version: number) => step(id, "submit", version),
    /** Writes one adjustment for each difference. */
    approveCount: (id: string, version: number) => step(id, "approve", version),
    cancelCount: (id: string, version: number) => step(id, "cancel", version),
  }
}
