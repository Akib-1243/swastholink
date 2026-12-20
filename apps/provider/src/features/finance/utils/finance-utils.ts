import type { IconName } from "@swastholink/ui/icons"
import type { FormValues } from "@/components/shared/entry-form"
import {
  formatMoney,
  humanize,
  statusTone,
  type Tone,
} from "@/lib/utils/record-format"
import type {
  FinanceAction,
  FinanceBoardConfig,
  FinancePage,
  FinanceRow,
} from "../types/records"

export interface FinanceTile {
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

/** The summary tiles above a finance board: the total plus the busiest states. */
export function summarizeFinance(
  rows: readonly FinanceRow[],
  meta: FinancePage["meta"],
  config: FinanceBoardConfig
): readonly FinanceTile[] {
  const tiles: FinanceTile[] = [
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
export function visibleFinanceActions(
  actions: readonly FinanceAction[],
  row: FinanceRow
): readonly FinanceAction[] {
  const state = String(row.status ?? "").toLowerCase()
  return actions.filter(
    (item) => !item.when?.length || item.when.includes(state)
  )
}

/** The JSON body of a create request: the workspace, the board's fixed values, then the form. */
export function createFinanceBody(
  workspaceId: string | undefined,
  config: FinanceBoardConfig,
  values: FormValues
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...config.createBody,
    ...values,
  }
}

/** The JSON body of a record action: the workspace and the version the caller read. */
export function financeActionBody(
  workspaceId: string | undefined,
  row: FinanceRow,
  action: FinanceAction
): Record<string, unknown> {
  return {
    ...(workspaceId ? { workspaceId } : {}),
    ...(action.versioned !== false && typeof row.version === "number"
      ? { version: row.version }
      : {}),
    ...action.body,
  }
}
