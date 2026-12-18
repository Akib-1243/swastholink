import type { Money } from "@swastholink/contracts"

/** "BDT 1,500.00"; "Price not available" when the package has none. */
export function formatPrice(price: Money | null) {
  if (!price) return "Price not available"
  const amount = Number(price.amount)
  if (!Number.isFinite(amount)) return `${price.currency} ${price.amount}`
  try {
    return new Intl.NumberFormat("en", { style: "currency", currency: price.currency, currencyDisplay: "code" }).format(amount)
  } catch {
    return `${price.currency} ${price.amount}`
  }
}

/** "3 items" from the quantities of all included services and tests. */
export function countItems(items: readonly { readonly quantity: number }[]) {
  const total = items.reduce((sum, item) => sum + item.quantity, 0)
  return total === 1 ? "1 item" : `${total} items`
}
