"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { useRef, useState, type FormEvent } from "react"
import { useCreatePaymentIntent } from "../hooks/use-create-payment-intent"
import { formatMoney } from "../utils/billing-display"

export function PayInvoiceForm({
  invoiceId,
  amountMinor,
  currency,
}: {
  readonly invoiceId: string
  readonly amountMinor: number
  readonly currency: string
}) {
  const router = useRouter()
  const pay = useCreatePaymentIntent()
  const [problem, setProblem] = useState("")
  const [paid, setPaid] = useState(false)
  const [amount, setAmount] = useState((amountMinor / 100).toFixed(2))
  // The same key is reused for a retry, so a repeated submit never charges twice.
  // It is created on the first submit rather than during render, which must stay pure.
  const idempotencyKey = useRef<string | null>(null)

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (pay.isPending) return
    setProblem("")
    setPaid(false)

    const entered = Number.parseFloat(amount)
    if (!Number.isFinite(entered) || entered <= 0) {
      setProblem("Enter an amount more than zero.")
      return
    }
    const minor = Math.round(entered * 100)
    if (minor > amountMinor) {
      setProblem(`Enter no more than ${formatMoney(amountMinor, currency)}.`)
      return
    }

    idempotencyKey.current ??= `invoice-${invoiceId}-${amountMinor}-${Date.now()}`

    try {
      await pay.mutateAsync({
        invoiceId,
        amountMinor: minor,
        currency,
        idempotencyKey: idempotencyKey.current,
      })
      setPaid(true)
      router.refresh()
    } catch (error) {
      if (error instanceof ApiError && error.status === 422) {
        setProblem("That payment was not accepted. Check the amount.")
      } else if (
        error instanceof ApiError &&
        (error.status === 401 || error.status === 419)
      ) {
        setProblem("Your session expired. Sign in again to pay.")
      } else {
        setProblem("The payment could not be made. Please try again.")
      }
    }
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle>
          <h3 className="text-base font-semibold">Pay this invoice</h3>
        </CardTitle>
        <CardDescription>
          Pay the full amount or part of it now.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <form className="space-y-4" onSubmit={submit} aria-label="Pay invoice">
          <div className="space-y-2">
            <Label htmlFor="billing-payment-amount">Amount to pay</Label>
            <Input
              id="billing-payment-amount"
              name="amount"
              type="number"
              min="0.01"
              step="0.01"
              inputMode="decimal"
              value={amount}
              onChange={(event) => setAmount(event.target.value)}
              required
              className="min-h-11 sm:min-h-9"
              aria-describedby="billing-payment-hint"
            />
            <p
              id="billing-payment-hint"
              className="text-sm text-muted-foreground"
            >
              Outstanding: {formatMoney(amountMinor, currency)}.
            </p>
          </div>

          {problem && (
            <p
              role="alert"
              className="flex items-start gap-2 rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
            >
              <icons.alert
                className="mt-0.5 size-4 shrink-0"
                aria-hidden="true"
              />
              {problem}
            </p>
          )}
          {paid && (
            <StatusBanner tone="success" title="Your payment was made." />
          )}

          <Button
            loading={pay.isPending}
            type="submit"
            disabled={pay.isPending}
            className="min-h-11 sm:min-h-9"
          >
            {pay.isPending
              ? "Paying..."
              : `Pay ${formatMoney(amountMinor, currency)}`}
          </Button>
        </form>
      </CardContent>
    </Card>
  )
}
