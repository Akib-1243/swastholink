"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/inventory",
  title: "Inventory",
  singular: "stock movement",
  fields: [
    { name: "productId", label: "Product ID", required: true },
    { name: "warehouseId", label: "Warehouse ID", required: true },
    { name: "quantityDelta", label: "Quantity change", required: true },
    { name: "reason", label: "Reason", kind: "textarea" },
  ],
}

export function SupplyInventoryView() {
  return <SupplyBoard config={CONFIG} />
}
