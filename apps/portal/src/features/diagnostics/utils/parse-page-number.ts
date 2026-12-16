export const MAX_PAGE = 100000

export function parsePageNumber(
  value: string | string[] | undefined
): number | null {
  if (value === undefined) return 1
  if (typeof value !== "string" || !/^\d+$/.test(value)) return null
  const page = Number(value)
  return page >= 1 && page <= MAX_PAGE ? page : null
}
