"use client"

import { AnalyticsBoard } from "./analytics-board"
import type { AnalyticsBoardConfig } from "../types/analytics-records"

const CONFIG: AnalyticsBoardConfig = {
  resource: "analytics/business-analytics",
  title: "Business analytics",
  singular: "analytics snapshot",
  statusField: "status",
  statusOptions: ["pending", "completed", "failed"],
}

/** Analytics: a register read from the admin API. */
export function AnalyticsView() {
  return <AnalyticsBoard config={CONFIG} />
}
