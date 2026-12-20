import type { IconName } from "@swastholink/ui/icons"
import type { FormValues } from "@/components/shared/entry-form"
import { humanize, statusTone, type Tone } from "@/lib/utils/record-format"
import type {
  MessagingAction,
  MessagingBoardConfig,
  MessagingPage,
  MessagingRow,
} from "../types/records"

export interface MessagingTile {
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

/** The summary tiles above a messaging board: the total plus the busiest states. */
export function summarizeMessaging(
  rows: readonly MessagingRow[],
  meta: MessagingPage["meta"],
  config: MessagingBoardConfig
): readonly MessagingTile[] {
  const tiles: MessagingTile[] = [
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
export function visibleMessagingActions(
  actions: readonly MessagingAction[],
  row: MessagingRow
): readonly MessagingAction[] {
  const state = String(row.status ?? "").toLowerCase()
  return actions.filter(
    (item) => !item.when?.length || item.when.includes(state)
  )
}

/** The JSON body of a create request: the workspace, the board's fixed values, then the form. */
export function createMessagingBody(
  workspaceId: string | undefined,
  config: MessagingBoardConfig,
  values: FormValues
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...config.createBody,
    ...values,
  }
}

/** The JSON body of a record action: the workspace and the version the caller read. */
export function messagingActionBody(
  workspaceId: string | undefined,
  row: MessagingRow,
  action: MessagingAction
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...(action.versioned !== false && typeof row.version === "number"
      ? { version: row.version }
      : {}),
    ...action.body,
  }
}
