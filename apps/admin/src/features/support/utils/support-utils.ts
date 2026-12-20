import type { IconName } from "@swastholink/ui/icons"
import { humanize, statusTone, type Tone } from "@/lib/format"
import type {
  SupportAction,
  SupportBoardConfig,
  SupportPage,
  SupportRow,
} from "../types/support-records"

export interface SupportTile {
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

/** The summary tiles above a support register: the total and the busiest states. */
export function summarizeSupport(
  rows: readonly SupportRow[],
  meta: SupportPage["meta"],
  config: SupportBoardConfig
): readonly SupportTile[] {
  const tiles: SupportTile[] = [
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
export function visibleSupportActions(
  actions: readonly SupportAction[],
  row: SupportRow
): readonly SupportAction[] {
  const state = String(row.status ?? "").toLowerCase()
  return actions.filter(
    (item) => !item.when?.length || item.when.includes(state)
  )
}

/** The JSON body of a record action: the version the caller read, then the action's own values. */
export function supportActionBody(
  row: SupportRow,
  actionItem: SupportAction
): Record<string, unknown> {
  return {
    ...(actionItem.versioned !== false && typeof row.version === "number"
      ? { version: row.version }
      : {}),
    ...actionItem.body,
  }
}
