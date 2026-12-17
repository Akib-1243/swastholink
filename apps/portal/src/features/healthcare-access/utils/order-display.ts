export const ORDERS_PER_PAGE = 20

export const orderStatusLabels = {
  placed: "Placed",
  accepted: "Accepted",
  fulfilled: "Fulfilled",
  cancelled: "Cancelled",
} as const satisfies Readonly<
  Record<"placed" | "accepted" | "fulfilled" | "cancelled", string>
>

export const orderStatusBadge = {
  placed: "warning",
  accepted: "info",
  fulfilled: "default",
  cancelled: "outline",
} as const satisfies Readonly<
  Record<
    "placed" | "accepted" | "fulfilled" | "cancelled",
    "default" | "info" | "warning" | "outline"
  >
>

/** Shows an amount in minor units as the currency the order was placed in. */
export function formatOrderAmount(
  minor: number,
  currency: string
): string {
  try {
    return new Intl.NumberFormat("en-GB", {
      style: "currency",
      currency,
    }).format(minor / 100)
  } catch {
    return `${(minor / 100).toFixed(2)} ${currency}`
  }
}

export function formatOrderTime(value: string | null): string {
  if (value === null) {
    return "Not available"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
