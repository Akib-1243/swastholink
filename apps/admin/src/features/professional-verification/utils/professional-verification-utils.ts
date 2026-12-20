import type { IconName } from "@swastholink/ui/icons"
import { humanize, statusTone, type Tone } from "@/lib/format"
import type {
  ProfessionalVerificationAction,
  ProfessionalVerificationBoardConfig,
  ProfessionalVerificationPage,
  ProfessionalVerificationRow,
} from "../types/professional-verification-records"

export interface ProfessionalVerificationTile {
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

/** The summary tiles above a professional verification register: the total and the busiest states. */
export function summarizeProfessionalVerification(
  rows: readonly ProfessionalVerificationRow[],
  meta: ProfessionalVerificationPage["meta"],
  config: ProfessionalVerificationBoardConfig
): readonly ProfessionalVerificationTile[] {
  const tiles: ProfessionalVerificationTile[] = [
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
export function visibleProfessionalVerificationActions(
  actions: readonly ProfessionalVerificationAction[],
  row: ProfessionalVerificationRow
): readonly ProfessionalVerificationAction[] {
  const state = String(row.status ?? "").toLowerCase()
  return actions.filter(
    (item) => !item.when?.length || item.when.includes(state)
  )
}

/** The JSON body of a record action: the version the caller read, then the action's own values. */
export function professionalVerificationActionBody(
  row: ProfessionalVerificationRow,
  actionItem: ProfessionalVerificationAction
): Record<string, unknown> {
  return {
    ...(actionItem.versioned !== false && typeof row.version === "number"
      ? { version: row.version }
      : {}),
    ...actionItem.body,
  }
}
