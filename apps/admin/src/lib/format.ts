/** Turns an API code such as `pending_review` into words. */
export function readable(code: string) {
  return code.replaceAll("_", " ")
}

export function formatDate(value: string | null) {
  return value ? new Date(value).toLocaleString() : "Unknown"
}
