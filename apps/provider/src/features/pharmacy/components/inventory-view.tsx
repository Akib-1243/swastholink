"use client"

import { PharmacyBoard } from "./pharmacy-board"
import type { PharmacyBoardConfig } from "../types/records"

const CONFIG: PharmacyBoardConfig = {
  resource: "supply-chain/inventory",
  title: "Pharmacy inventory",
  singular: "stock entry",
  titleField: "productId",
}

export function PharmacyInventoryView() {
  return <PharmacyBoard config={CONFIG} />
}
