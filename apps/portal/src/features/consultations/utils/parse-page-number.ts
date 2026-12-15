export const MAX_PAGE = 100000

/** Page number from the URL: 1 when absent, null when it is not a valid page. */
export function parsePageNumber(
  value: string | string[] | undefined
): number | null {
  if (value === undefined) return 1
  if (typeof value !== "string" || !/^\d+$/.test(value)) return null
  const page = Number(value)
  return page >= 1 && page <= MAX_PAGE ? page : null
}
