"use client"

import { AnalyticsBoard } from "./analytics-board"
import type { AnalyticsBoardConfig } from "../types/analytics-records"

const CONFIG: AnalyticsBoardConfig = {
  resource: "analytics/reporting",
  title: "Reports",
  singular: "report",
  statusField: "status",
  statusOptions: ["requested", "processing", "completed", "failed"],
}

/** Reports: a register read from the admin API. */
export function ReportsView() {
  return <AnalyticsBoard config={CONFIG} />
}
