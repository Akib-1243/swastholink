/** One audit row, read defensively: the API owns the exact shape. */
export type AccessLogRow = Record<string, unknown>

export interface AccessLogResult {
  readonly rows: readonly AccessLogRow[]
  readonly total: number
}
