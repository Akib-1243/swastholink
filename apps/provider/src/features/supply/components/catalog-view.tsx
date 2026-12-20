"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/product-catalog",
  title: "Product catalog",
  singular: "product",
  statusField: "status",
  statusOptions: ["active", "inactive", "archived"],
  fields: [
    { name: "name", label: "Product name", required: true },
    { name: "sku", label: "SKU" },
    { name: "category", label: "Category" },
    { name: "unit", label: "Unit" },
  ],
}

export function SupplyCatalogView() {
  return <SupplyBoard config={CONFIG} />
}
