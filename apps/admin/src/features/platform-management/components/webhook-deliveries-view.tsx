"use client"

import type { WebhookDeliveryStatus } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { useState } from "react"
import {
  useRetryWebhookDelivery,
  useWebhookDeliveries,
} from "../hooks/use-webhook-deliveries"
import { badgeVariant, statusTone } from "@/lib/format"

const PAGE_SIZE = 20
const PILL = "rounded-full"
const FILTER = "w-auto rounded-full bg-muted/60 shadow-sm shadow-foreground/5"
const GRID = "grid gap-4 md:grid-cols-2 xl:grid-cols-3"
const STATUSES: readonly WebhookDeliveryStatus[] = [
  "failed",
  "pending",
  "delivered",
]

function when(value: string | null): string {
  if (!value) return "—"
  return new Date(value).toLocaleString("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  })
}

function messageOf(error: unknown, fallback: string): string {
  return error instanceof Error && error.message ? error.message : fallback
}

function Fact({
  label,
  value,
}: {
  readonly label: string
  readonly value: string
}) {
  return (
    <div className="min-w-0">
      <dt className="truncate text-xs text-muted-foreground">{label}</dt>
      <dd className="truncate font-medium" title={value}>
        {value}
      </dd>
    </div>
  )
}

/** The webhook dead-letter view: outbox events sent to subscribers, with a retry on failed deliveries. */
export function WebhookDeliveriesView() {
  const [status, setStatus] = useState<"" | WebhookDeliveryStatus>("failed")
  const [page, setPage] = useState(1)
  const [notice, setNotice] = useState("")
  const [retryError, setRetryError] = useState("")
  const deliveries = useWebhookDeliveries(status, page, PAGE_SIZE)
  const retryDelivery = useRetryWebhookDelivery()

  const rows = deliveries.data?.data ?? []
  const total = deliveries.data?.meta.total ?? 0
  const perPage = deliveries.data?.meta.perPage ?? PAGE_SIZE
  const loading = deliveries.isPending
  const error = deliveries.isError
    ? messageOf(deliveries.error, "The webhook deliveries could not be loaded.")
    : retryError
  const busy = retryDelivery.isPending ? (retryDelivery.variables ?? "") : ""
  const reload = () => void deliveries.refetch()

  function retry(id: string) {
    setNotice("")
    setRetryError("")
    retryDelivery.mutate(id, {
      onSuccess: () =>
        setNotice("Delivery re-queued. The next dispatch run sends it again."),
      onError: (failure: unknown) =>
        setRetryError(messageOf(failure, "The delivery could not be retried.")),
    })
  }

  const pages = Math.max(1, Math.ceil(total / Math.max(1, perPage)))

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center gap-3">
        <NativeSelect
          aria-label="Status"
          value={status}
          onChange={(event) => {
            setStatus(event.target.value as "" | WebhookDeliveryStatus)
            setPage(1)
          }}
          className={FILTER}
        >
          <NativeSelectOption value="">Any status</NativeSelectOption>
          {STATUSES.map((value) => (
            <NativeSelectOption key={value} value={value}>
              {value}
            </NativeSelectOption>
          ))}
        </NativeSelect>
        <div className="ml-auto flex items-center gap-2">
          <Button
            size="sm"
            variant="ghost"
            className={PILL + " bg-muted/60"}
            onClick={reload}
          >
            Refresh
          </Button>
        </div>
      </div>

      {notice ? (
        <StatusBanner tone="success" title={notice} className="border-0" />
      ) : null}
      {error ? (
        <StatusBanner tone="error" title={error} className="border-0" />
      ) : null}

      {loading ? (
        <div role="status" aria-label="Loading" className={GRID}>
          {[0, 1, 2].map((key) => (
            <Skeleton key={key} className="h-40 w-full rounded-3xl" />
          ))}
        </div>
      ) : error && rows.length === 0 ? (
        <ErrorState
          title="Webhook deliveries could not be loaded"
          description={error}
          onRetry={reload}
        />
      ) : rows.length === 0 ? (
        <EmptyState
          icon="alert"
          className="rounded-3xl bg-muted/40"
          title="No deliveries match these filters."
          description="Change the status filter to see deliveries that were sent or are waiting to be sent."
        />
      ) : (
        <div className={GRID}>
          {rows.map((delivery) => (
            <Card key={delivery.id} className="h-full rounded-3xl ui-feedback">
              <CardHeader>
                <div className="flex items-start justify-between gap-3">
                  <CardTitle className="min-w-0 text-base leading-6 font-semibold tracking-tight break-words">
                    {delivery.eventType ?? "Unknown event"}
                  </CardTitle>
                  <Badge
                    variant={badgeVariant(statusTone(delivery.status))}
                    className="px-2.5 py-1"
                  >
                    {delivery.status}
                  </Badge>
                </div>
              </CardHeader>
              <CardContent className="flex-1">
                <p
                  className="truncate text-sm"
                  title={delivery.targetUrl ?? undefined}
                >
                  {delivery.targetUrl ?? "Unknown target"}
                </p>
                <dl className="mt-3 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                  <Fact
                    label="Attempts"
                    value={`${delivery.attempts} attempts`}
                  />
                  <Fact
                    label="Response"
                    value={
                      delivery.responseCode === null
                        ? "No response"
                        : `HTTP ${delivery.responseCode}`
                    }
                  />
                  <Fact
                    label="Next attempt"
                    value={when(delivery.nextAttemptAt)}
                  />
                  <Fact label="Delivered" value={when(delivery.deliveredAt)} />
                </dl>
              </CardContent>
              <CardFooter className="flex flex-wrap items-center gap-2">
                <span className="text-xs text-muted-foreground">
                  Delivery {delivery.id}
                </span>
                {delivery.status === "failed" ? (
                  <Button
                    size="sm"
                    variant="outline"
                    className={PILL + " ml-auto"}
                    disabled={busy === delivery.id}
                    onClick={() => void retry(delivery.id)}
                  >
                    {busy === delivery.id ? "Retrying…" : "Retry"}
                  </Button>
                ) : null}
              </CardFooter>
            </Card>
          ))}
        </div>
      )}

      {total > perPage ? (
        <nav
          aria-label="Pages"
          className="flex flex-wrap items-center justify-between gap-3 rounded-3xl bg-muted/40 px-5 py-3 text-sm text-muted-foreground"
        >
          <span>
            Page {page} of {pages} · {total.toLocaleString("en-GB")} in total
          </span>
          <span className="flex gap-2">
            <Button
              size="sm"
              variant="outline"
              className={PILL}
              disabled={page <= 1}
              onClick={() => setPage((current) => Math.max(1, current - 1))}
            >
              Previous
            </Button>
            <Button
              size="sm"
              variant="outline"
              className={PILL}
              disabled={page >= pages}
              onClick={() => setPage((current) => current + 1)}
            >
              Next
            </Button>
          </span>
        </nav>
      ) : null}
    </div>
  )
}
