import type { IconName } from "@swastholink/ui/icons"
import type { FormValues } from "@/components/shared/entry-form"
import { humanize, statusTone, type Tone } from "@/lib/utils/record-format"
import type {
  IntegrationAction,
  IntegrationBoardConfig,
  IntegrationPage,
  IntegrationRow,
} from "../types/records"

export interface IntegrationTile {
  readonly label: string
  readonly value: string
  readonly icon: IconName
}

const TONE_ICON: Readonly<Record<Tone, IconName>> = {
  positive: "check",
  attention: "clock",
  negative: "alert",
  neutral: "shield",
}

/** The summary tiles above a integration board: the total plus the busiest states. */
export function summarizeIntegration(
  rows: readonly IntegrationRow[],
  meta: IntegrationPage["meta"],
  config: IntegrationBoardConfig
): readonly IntegrationTile[] {
  const tiles: IntegrationTile[] = [
    {
      label: "Total",
      value: (meta?.total ?? rows.length).toLocaleString("en-GB"),
      icon: "history",
    },
  ]
  if (config.statusField) {
    const counts = new Map<string, number>()
    for (const row of rows) {
      const value = row[config.statusField]
      if (typeof value === "string" && value) {
        counts.set(value, (counts.get(value) ?? 0) + 1)
      }
    }
    for (const [key, count] of [...counts.entries()].slice(0, 3)) {
      tiles.push({
        label: humanize(key),
        value: count.toLocaleString("en-GB"),
        icon: TONE_ICON[statusTone(key)],
      })
    }
  }
  return tiles
}

/** The actions a record in its current state may run. */
export function visibleIntegrationActions(
  actions: readonly IntegrationAction[],
  row: IntegrationRow
): readonly IntegrationAction[] {
  const state = String(row.status ?? "").toLowerCase()
  return actions.filter(
    (item) => !item.when?.length || item.when.includes(state)
  )
}

/** The JSON body of a create request: the workspace, the board's fixed values, then the form. */
export function createIntegrationBody(
  workspaceId: string | undefined,
  config: IntegrationBoardConfig,
  values: FormValues
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...config.createBody,
    ...values,
  }
}

/** The JSON body of a record action: the workspace and the version the caller read. */
export function interoperabilityActionBody(
  workspaceId: string | undefined,
  row: IntegrationRow,
  action: IntegrationAction
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...(action.versioned !== false && typeof row.version === "number"
      ? { version: row.version }
      : {}),
    ...action.body,
  }
}
