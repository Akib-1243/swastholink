import type {
  CreateProductRequest,
  Product,
  UpdateProductRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/supply-chain/product-catalog"

type ProductFilters = {
  /** The own products of this workspace and the shared ones. */
  workspaceId?: string
  medicationId?: string
  category?: string
  status?: string
  search?: string
}

export function createSupplyProductsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<Product, ProductFilters>(transport, BASE_PATH),

    create(body: CreateProductRequest): Promise<Product> {
      return transport.post<Product>(BASE_PATH, { body })
    },

    /** `status: "retired"` takes it off the list. */
    update(id: string, body: UpdateProductRequest): Promise<Product> {
      return transport.patch<Product>(resourcePath(BASE_PATH, id), { body })
    },
  }
}
