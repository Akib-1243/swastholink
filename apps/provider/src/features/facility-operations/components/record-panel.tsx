"use client"

import { useParams } from "next/navigation"
import { ActionButton } from "@/components/shared/action-button"
import { DetailList } from "@/components/shared/detail-list"
import { SectionCard } from "@/components/shared/section-card"
import {
  badgeVariant,
  formatValue,
  humanize,
  statusTone,
  titleOf,
} from "@/lib/utils/record-format"
import { Badge } from "@swastholink/ui/components/badge"
import { Button, ButtonLink } from "@swastholink/ui/components/button"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { cn } from "@swastholink/ui/lib/utils"
import {
  useFacilityAction,
  useFacilityRecord,
} from "../hooks/use-facility-operations-records"
import type { FacilityAction, FacilityRow } from "../types/records"
import {
  facilityOperationsActionBody,
  visibleFacilityActions,
} from "../utils/facility-operations-utils"

const PILL = "rounded-full"

function caption(value: string) {
  return value.charAt(0).toUpperCase() + value.slice(1)
}

function factsOf(row: FacilityRow, statusField: string) {
  return Object.entries(row).filter(
    (entry): entry is [string, string | number | boolean] =>
      entry[0] !== "id" &&
      entry[0] !== statusField &&
      ["string", "number", "boolean"].includes(typeof entry[1])
  )
}

/**
 * One facility record: its state, the facts it carries, and the actions it
 * allows right now — read from `/api/v1/<resource>/<id>`.
 */
export function FacilityRecordPanel({
  resource,
  singular,
  statusField = "status",
  titleField,
  detailBase,
  actions = [],
}: {
  readonly resource: string
  readonly singular: string
  readonly statusField?: string
  readonly titleField?: string
  readonly detailBase?: string
  readonly actions?: readonly FacilityAction[]
}) {
  const params = useParams<Record<string, string>>()
  const workspaceId = params?.workspaceId
  const idParam =
    Object.keys(params ?? {}).find((key) => key !== "workspaceId") ?? "id"
  const id = params?.[idParam] ?? ""
  const record = useFacilityRecord(
    resource,
    id,
    workspaceId ? { workspaceId } : {}
  )
  const act = useFacilityAction(resource)

  const row = record.data
  const state = row && statusField ? row[statusField] : undefined
  const facts = row ? factsOf(row, statusField) : []
  const allowed = row ? visibleFacilityActions(actions, row) : []
  const base = `/w/${workspaceId ?? ""}`

  return (
    <SectionCard
      title={row ? titleOf(row, titleField) : `${caption(singular)} details`}
      action={
        <div className="flex flex-wrap items-center gap-2">
          {detailBase ? (
            <ButtonLink
              href={`${base}${detailBase}`}
              size="sm"
              variant="ghost"
              className={cn(PILL, "bg-muted/60")}
            >
              Back to list
            </ButtonLink>
          ) : null}
          <Button
            size="sm"
            variant="ghost"
            className={cn(PILL, "bg-muted/60")}
            onClick={() => void record.refetch()}
          >
            Refresh
          </Button>
        </div>
      }
    >
      {record.isPending ? (
        <div role="status" aria-label="Loading" className="space-y-3">
          <Skeleton className="h-8 w-56 rounded-full" />
          <Skeleton className="h-40 w-full rounded-3xl" />
        </div>
      ) : record.isError ? (
        <ErrorState
          title={`${caption(singular)} could not be loaded`}
          description={
            record.error instanceof Error
              ? record.error.message
              : "This record could not be loaded."
          }
          onRetry={() => void record.refetch()}
        />
      ) : row ? (
        <div className="space-y-6">
          {typeof state === "string" && state ? (
            <Badge
              variant={badgeVariant(statusTone(state))}
              className="px-3 py-1"
            >
              {humanize(state)}
            </Badge>
          ) : null}
          <MotionList
            as="div"
            className="rounded-3xl bg-muted/40 p-5 shadow-sm shadow-foreground/5"
          >
            <MotionItem as="div">
              <DetailList
                items={facts.map(([key, value]) => ({
                  label: humanize(key),
                  value: formatValue(value),
                }))}
              />
            </MotionItem>
          </MotionList>
          {allowed.length ? (
            <div className="flex flex-wrap items-center gap-2">
              {allowed.map((item) => (
                <ActionButton
                  key={item.label}
                  label={item.label}
                  confirm={item.confirm}
                  variant={
                    item.tone === "destructive" ? "destructive" : "outline"
                  }
                  onDone={() => void record.refetch()}
                  action={() =>
                    act.mutateAsync({
                      id: row.id,
                      verb: item.verb,
                      method: item.method,
                      body: facilityOperationsActionBody(
                        workspaceId,
                        row,
                        item
                      ),
                    })
                  }
                />
              ))}
            </div>
          ) : null}
        </div>
      ) : null}
    </SectionCard>
  )
}
