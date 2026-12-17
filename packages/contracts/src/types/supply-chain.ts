/** Something kept in stock. Without `workspaceId` it belongs to the shared list. */
export interface Product {
  readonly id: string
  readonly workspaceId: string | null
  /** The entry of the medicine list. Only such a product can be dispensed. */
  readonly medicationId: string | null
  /** Never changes. */
  readonly code: string
  readonly name: string
  readonly category:
    "medicine" | "consumable" | "equipment" | "reagent" | "other"
  /** What one counted piece is, for example tablet or box. */
  readonly unit: string
  /** Always true for medicine. */
  readonly requiresBatch: boolean
  readonly requiresColdChain: boolean
  readonly status: "active" | "retired"
  readonly version: number
}

type ProductOptions = Partial<
  Pick<
    Product,
    "medicationId" | "requiresBatch" | "requiresColdChain" | "status"
  >
>

export type CreateProductRequest = ProductOptions &
  Pick<Product, "code" | "name" | "category" | "unit"> & {
    readonly workspaceId?: string | null
  }

/** `unit`, `category` and `medicationId` are fixed once the product has a batch. */
export type UpdateProductRequest = ProductOptions &
  Partial<Pick<Product, "name" | "category" | "unit">> & {
    readonly version: number
  }

export interface Warehouse {
  readonly id: string
  readonly workspaceId: string
  readonly facilityId: string | null
  /** Never changes. */
  readonly code: string
  readonly name: string
  readonly warehouseType: "main" | "pharmacy" | "ward" | "cold_store"
  readonly status: "active" | "closed"
  readonly version: number
}

export type CreateWarehouseRequest = Pick<
  Warehouse,
  "workspaceId" | "code" | "name" | "warehouseType"
> &
  Partial<Pick<Warehouse, "facilityId">>

export type UpdateWarehouseRequest = Partial<
  Pick<Warehouse, "name" | "warehouseType" | "facilityId" | "status">
> & { readonly version: number }

/** One lot of a product. */
export interface ProductBatch {
  readonly id: string
  readonly productId: string
  readonly productName: string
  readonly lotNumber: string
  readonly manufacturer: string | null
  /** `YYYY-MM-DD`. */
  readonly manufacturedOn: string | null
  readonly expiresOn: string | null
  /** Past `expiresOn`, whatever the status says. */
  readonly isExpired: boolean
  readonly status: "available" | "quarantine" | "recalled" | "expired"
  readonly version: number
}

/** Medicine needs `expiresOn`. */
export type CreateProductBatchRequest = Pick<
  ProductBatch,
  "productId" | "lotNumber"
> &
  Partial<Pick<ProductBatch, "manufacturer" | "manufacturedOn" | "expiresOn">>

/** How much of one batch is in one warehouse now. */
export interface StockBalance {
  readonly id: string
  readonly workspaceId: string
  readonly warehouseId: string
  readonly warehouseName: string
  readonly productId: string
  readonly productName: string
  readonly batchId: string
  readonly lotNumber: string
  readonly expiresOn: string | null
  readonly isExpired: boolean
  readonly batchStatus: ProductBatch["status"]
  readonly quantity: number
  readonly unit: string
  readonly updatedAt: string | null
}

/** Never changes. A mistake is corrected with another movement. */
export interface StockMovement {
  readonly id: string
  readonly warehouseId: string
  readonly batchId: string
  /** More than zero came in, less than zero went out. */
  readonly quantityDelta: number
  readonly movementType:
    | "receipt"
    | "dispense"
    | "transfer_out"
    | "transfer_in"
    | "distribution"
    | "return"
    | "adjustment"
    | "disposal"
  readonly reasonCode: string | null
  /** What caused it, for example `stock_count`. Null when a person wrote it. */
  readonly sourceType: string | null
  readonly occurredAt: string
  readonly professionalId: string | null
}

export interface StockBalanceDetail extends StockBalance {
  /** The newest 50. */
  readonly movements: readonly StockMovement[]
}

export type CreateStockMovementRequest = Pick<
  StockMovement,
  "warehouseId" | "batchId" | "quantityDelta" | "occurredAt"
> & {
  /** A new UUID for each movement. A retry with the same one returns the first answer. */
  readonly idempotencyKey: string
} & (
    | { readonly movementType: "receipt"; readonly reasonCode?: string | null }
    | {
        readonly movementType: "adjustment" | "disposal"
        readonly reasonCode: string
      }
  )

export interface StockCountItem {
  readonly batchId: string
  readonly productName: string
  readonly lotNumber: string
  readonly unit: string
  /** What the system said when the count was written down. */
  readonly expectedQuantity: number
  readonly countedQuantity: number
  readonly difference: number
}

export interface StockCount {
  readonly id: string
  readonly workspaceId: string
  readonly warehouseId: string
  /** `YYYY-MM-DD`. */
  readonly countedOn: string
  readonly countedByProfessionalId: string | null
  /** Null until approved, and when the manager is not a professional. */
  readonly approvedByProfessionalId: string | null
  readonly items: readonly StockCountItem[]
  readonly status: "draft" | "submitted" | "approved" | "cancelled"
  readonly version: number
}

export interface CreateStockCountRequest {
  readonly warehouseId: string
  readonly countedOn: string
  readonly items: readonly Pick<StockCountItem, "batchId" | "countedQuantity">[]
}
