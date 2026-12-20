"use client"

import { ApiError } from "@swastholink/api-client"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useParams } from "next/navigation"
import {
  badgeVariant,
  factsOf,
  formatValue,
  humanize,
  statusTone,
  titleOf,
} from "@/lib/format"
import {
  useProvidersAction,
  useProvidersRecord,
} from "../hooks/use-providers-records"
import type { ProvidersAction } from "../types/providers-records"
import {
  providersActionBody,
  visibleProvidersActions,
} from "../utils/providers-utils"

const PILL = "rounded-full"

function explain(error: unknown) {
  if (
    error instanceof ApiError &&
    (error.status === 401 || error.status === 403)
  ) {
    return "Confirm your password to refresh access."
  }
  return error instanceof Error
    ? error.message
    : "The record could not be loaded."
}

/**
 * One providers record: its state, the facts it carries, and the actions it
 * allows right now — read from `/api/v1/<resource>/<id>`.
 */
export function ProvidersRecordPanel({
  resource,
  singular,
  statusField = "status",
  titleField,
  actions = [],
}: {
  readonly resource: string
  readonly singular: string
  readonly statusField?: string
  readonly titleField?: string
  readonly actions?: readonly ProvidersAction[]
}) {
  const params = useParams<Record<string, string>>()
  const id = Object.values(params ?? {})[0] ?? ""
  const record = useProvidersRecord(resource, id, {})
  const act = useProvidersAction(resource)

  const row = record.data
  const state = row && statusField ? row[statusField] : undefined
  const facts = row ? factsOf(row, [statusField]) : []
  const allowed = row ? visibleProvidersActions(actions, row) : []
  const caption = singular.charAt(0).toUpperCase() + singular.slice(1)

  if (record.isPending) {
    return (
      <div role="status" aria-label="Loading" className="space-y-3">
        <Skeleton className="h-8 w-56 rounded-full" />
        <Skeleton className="h-40 w-full rounded-3xl" />
      </div>
    )
  }
  if (record.isError) {
    return (
      <ErrorState
        title={`${caption} could not be loaded`}
        description={explain(record.error)}
        onRetry={() => void record.refetch()}
      />
    )
  }
  if (!row) return null

  return (
    <MotionList as="div" className="space-y-4">
      <MotionItem as="div">
        <Card className="rounded-3xl">
          <CardHeader>
            <div className="flex flex-wrap items-start justify-between gap-3">
              <CardTitle className="min-w-0 text-lg font-semibold tracking-tight break-words">
                {titleOf(row, titleField)}
              </CardTitle>
              {typeof state === "string" && state ? (
                <Badge
                  variant={badgeVariant(statusTone(state))}
                  className="px-3 py-1"
                >
                  {humanize(state)}
                </Badge>
              ) : null}
            </div>
          </CardHeader>
          <CardContent className="space-y-4">
            <div className="rounded-2xl bg-muted/40 p-5 shadow-sm shadow-foreground/5">
              <dl className="grid gap-x-6 gap-y-4 sm:grid-cols-[repeat(auto-fit,minmax(12rem,1fr))]">
                {facts.map(([key, value]) => (
                  <div key={key} className="min-w-0">
                    <dt className="text-xs text-muted-foreground">
                      {humanize(key)}
                    </dt>
                    <dd className="font-medium break-words">
                      {formatValue(value)}
                    </dd>
                  </div>
                ))}
              </dl>
            </div>
            <div className="flex flex-wrap items-center gap-2">
              <Button
                size="sm"
                variant="ghost"
                className={PILL + " bg-muted/60"}
                onClick={() => void record.refetch()}
              >
                Refresh
              </Button>
              {allowed.map((item) => (
                <Button
                  key={item.label}
                  size="sm"
                  variant={
                    item.tone === "destructive" ? "destructive" : "outline"
                  }
                  className={PILL}
                  disabled={act.isPending}
                  onClick={() => {
                    if (item.confirm && !window.confirm(item.confirm)) return
                    act.mutate({
                      id: row.id,
                      verb: item.verb,
                      method: item.method,
                      body: providersActionBody(row, item),
                    })
                  }}
                >
                  {item.label}
                </Button>
              ))}
            </div>
          </CardContent>
        </Card>
      </MotionItem>
    </MotionList>
  )
}
