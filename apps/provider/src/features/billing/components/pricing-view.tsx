"use client"

import { BillingBoard } from "./billing-board"
import type { BillingBoardConfig } from "../types/records"

const CONFIG: BillingBoardConfig = {
  resource: "finance/service-pricing",
  title: "Pricing",
  singular: "price",
  statusField: "status",
  statusOptions: ["draft", "active", "inactive", "archived"],
}

export function BillingPricingView() {
  return <BillingBoard config={CONFIG} />
}
