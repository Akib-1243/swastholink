export const INVOICES_PER_PAGE = 20

/**
 * The money an amount of minor units is worth.
 *
 * Amounts are held in the smallest unit of the currency, so 500000 minor units
 * of BDT is 5,000.00 taka.
 */
export function formatMoney(
  amountMinor: number,
  currency: string,
  locale = "en-BD"
): string {
  const value = Number.isFinite(amountMinor) ? amountMinor / 100 : 0
  try {
    return new Intl.NumberFormat(locale, {
      style: "currency",
      currency,
    }).format(value)
  } catch {
    return `${value.toFixed(2)} ${currency}`
  }
}

/** The plain-language state of an invoice. */
export function invoiceStatusLabel(status: string): string {
  switch (status) {
    case "issued":
      return "Awaiting payment"
    case "partially_paid":
      return "Part paid"
    case "paid":
      return "Paid"
    case "void":
      return "Cancelled"
    default:
      return "Awaiting payment"
  }
}

/** The plain-language state of a payment. */
export function paymentStatusLabel(status: string): string {
  switch (status) {
    case "pending":
      return "Pending"
    case "paid":
      return "Paid"
    case "failed":
      return "Failed"
    case "refunded":
      return "Refunded"
    default:
      return "Pending"
  }
}

/** The plain-language state of a receivable, which is money owed. */
export function receivableStatusLabel(status: string): string {
  switch (status) {
    case "outstanding":
      return "Awaiting payment"
    case "partially_paid":
      return "Part paid"
    case "settled":
      return "Paid"
    case "void":
      return "Cancelled"
    default:
      return "Awaiting payment"
  }
}

/** When the invoice was issued, in the patient's own timezone. */
export function invoiceDate(value: string | null): string {
  if (!value) {
    return "Not available"
  }
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) {
    return "Not available"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeZone: "Asia/Dhaka",
  }).format(date)
}
