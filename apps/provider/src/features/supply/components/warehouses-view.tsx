"use client"

import { SupplyBoard } from "./supply-board"
import type { SupplyBoardConfig } from "../types/records"

const CONFIG: SupplyBoardConfig = {
  resource: "supply-chain/warehouses",
  title: "Warehouses",
  singular: "warehouse",
  statusField: "status",
  statusOptions: ["active", "inactive", "closed"],
  fields: [
    { name: "name", label: "Warehouse name", required: true },
    { name: "code", label: "Code" },
    { name: "locationId", label: "Location ID" },
  ],
}

export function SupplyWarehousesView() {
  return <SupplyBoard config={CONFIG} />
}
