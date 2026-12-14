export interface ConsultationListItem {
  readonly id: string
  readonly modality: string
  readonly status: string
}
export interface ConsultationList {
  readonly data: readonly ConsultationListItem[]
  readonly hasNext: boolean
}
const uuid = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i
function record(value: unknown): value is Record<string, unknown> {
  return typeof value === "object" && value !== null && !Array.isArray(value)
}
export function parseConsultationList(
  value: unknown,
  page: number,
  perPage: number
): ConsultationList {
  if (
    !record(value) ||
    !Array.isArray(value.data) ||
    value.data.length > perPage
  )
    throw new Error("Invalid consultation list")
  const data = value.data.map((item: unknown) => {
    if (
      !record(item) ||
      typeof item.id !== "string" ||
      !uuid.test(item.id) ||
      typeof item.modality !== "string" ||
      !item.modality.trim() ||
      typeof item.status !== "string" ||
      !item.status.trim()
    )
      throw new Error("Invalid consultation item")
    return { id: item.id, modality: item.modality, status: item.status }
  })
  if (new Set(data.map((item) => item.id)).size !== data.length)
    throw new Error("Duplicate consultation")
  let hasNext: boolean
  if (value.meta !== undefined) {
    if (
      !record(value.meta) ||
      value.meta.page !== page ||
      value.meta.per_page !== perPage
    )
      throw new Error("Invalid consultation pagination")
    const total = value.meta.total
    if (total !== undefined) {
      if (
        typeof total !== "number" ||
        !Number.isSafeInteger(total) ||
        total < 0 ||
        (data.length > 0 && total < (page - 1) * perPage + data.length)
      )
        throw new Error("Invalid consultation total")
      hasNext = total > page * perPage
    } else hasNext = data.length === perPage
  } else hasNext = data.length === perPage
  return { data, hasNext }
}
