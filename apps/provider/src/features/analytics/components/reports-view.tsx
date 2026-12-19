"use client"

import { AnalyticsBoard } from "./analytics-board"
import type { AnalyticsBoardConfig } from "../types/records"

const CONFIG: AnalyticsBoardConfig = {
  resource: "analytics/reporting",
  title: "Reports",
  singular: "report",
  statusField: "status",
  statusOptions: ["requested", "processing", "completed", "failed"],
}

export function ReportsView() {
  return <AnalyticsBoard config={CONFIG} />
}
