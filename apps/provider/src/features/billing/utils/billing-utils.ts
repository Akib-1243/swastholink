import type { IconName } from "@swastholink/ui/icons"
import type { FormValues } from "@/components/shared/entry-form"
import {
  formatMoney,
  humanize,
  statusTone,
  type Tone,
} from "@/lib/utils/record-format"
import type {
  BillingAction,
  BillingBoardConfig,
  BillingPage,
  BillingRow,
} from "../types/records"

export interface BillingTile {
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

const MONEY_KEYS = [
  "amount",
  "totalAmount",
  "total",
  "balance",
  "outstanding",
] as const

/** The summary tiles above a billing board: the total plus the busiest states. */
export function summarizeBilling(
  rows: readonly BillingRow[],
  meta: BillingPage["meta"],
  config: BillingBoardConfig
): readonly BillingTile[] {
  const tiles: BillingTile[] = [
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
  const money = rows.reduce((sum, row) => {
    for (const key of MONEY_KEYS) {
      const value = row[key]
      if (typeof value === "number") return sum + value
    }
    return sum
  }, 0)
  if (money > 0) {
    tiles.push({
      label: "Value on this page",
      value: formatMoney(money),
      icon: "building",
    })
  }
  return tiles
}

/** The actions a record in its current state may run. */
export function visibleBillingActions(
  actions: readonly BillingAction[],
  row: BillingRow
): readonly BillingAction[] {
  const state = String(row.status ?? "").toLowerCase()
  return actions.filter(
    (item) => !item.when?.length || item.when.includes(state)
  )
}

/** The JSON body of a create request: the workspace, the board's fixed values, then the form. */
export function createBillingBody(
  workspaceId: string | undefined,
  config: BillingBoardConfig,
  values: FormValues
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...config.createBody,
    ...values,
  }
}

/** The JSON body of a record action: the workspace and the version the caller read. */
export function billingActionBody(
  workspaceId: string | undefined,
  row: BillingRow,
  action: BillingAction
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...(action.versioned !== false && typeof row.version === "number"
      ? { version: row.version }
      : {}),
    ...action.body,
  }
}
