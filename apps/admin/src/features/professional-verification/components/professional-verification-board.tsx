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
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { SearchBar } from "@swastholink/ui/components/search-bar"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatCard } from "@swastholink/ui/components/stat-card"
import { cn } from "@swastholink/ui/lib/utils"
import { useMemo, useState } from "react"
import {
  badgeVariant,
  factsOf,
  formatValue,
  humanize,
  statusTone,
  titleOf,
} from "@/lib/format"
import {
  useProfessionalVerificationAction,
  useProfessionalVerificationList,
} from "../hooks/use-professional-verification-records"
import { parseProfessionalVerificationFilters } from "../schemas/professional-verification-schema"
import type {
  ProfessionalVerificationBoardConfig,
  ProfessionalVerificationRow,
} from "../types/professional-verification-records"
import {
  professionalVerificationActionBody,
  summarizeProfessionalVerification,
  visibleProfessionalVerificationActions,
} from "../utils/professional-verification-utils"

const PAGE_SIZE = 12
const PILL = "rounded-full"
const FILTER = "w-auto rounded-full bg-muted/60 shadow-sm shadow-foreground/5"
const GRID = "grid gap-4 md:grid-cols-2 xl:grid-cols-3"

function explain(error: unknown) {
  if (
    error instanceof ApiError &&
    (error.status === 401 || error.status === 403)
  ) {
    return "Confirm your password to refresh access."
  }
  return error instanceof Error
    ? error.message
    : "The request could not be completed."
}

function RowStatus({
  row,
  statusField,
}: {
  readonly row: ProfessionalVerificationRow
  readonly statusField?: string
}) {
  const value = statusField ? row[statusField] : undefined
  if (typeof value !== "string" || !value) return null
  return (
    <Badge variant={badgeVariant(statusTone(value))} className="px-2.5 py-1">
      {humanize(value)}
    </Badge>
  )
}

function RowFacts({
  row,
  skip,
}: {
  readonly row: ProfessionalVerificationRow
  readonly skip: readonly (string | undefined)[]
}) {
  const facts = factsOf(row, skip).slice(0, 6)
  if (!facts.length) return null
  return (
    <dl className="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
      {facts.map(([key, value]) => (
        <div key={key} className="min-w-0">
          <dt className="truncate text-xs text-muted-foreground">
            {humanize(key)}
          </dt>
          <dd className="truncate font-medium" title={formatValue(value)}>
            {formatValue(value)}
          </dd>
        </div>
      ))}
    </dl>
  )
}

function LoadingGrid() {
  return (
    <div role="status" aria-label="Loading" className={GRID}>
      {[0, 1, 2, 3, 4, 5].map((key) => (
        <Skeleton key={key} className="h-40 w-full rounded-3xl" />
      ))}
    </div>
  )
}

/** The professional verification register: search, status filter, summary cards and staggered record cards. */
export function ProfessionalVerificationBoard({
  config,
}: {
  readonly config: ProfessionalVerificationBoardConfig
}) {
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState("")
  const [status, setStatus] = useState("")

  const filters = parseProfessionalVerificationFilters({ search, status, page })
  const query = {
    ...config.query,
    page: filters.page,
    perPage: PAGE_SIZE,
    ...(config.searchable === false || !filters.search
      ? {}
      : { search: filters.search }),
    ...(config.statusField && filters.status
      ? { [config.statusField]: filters.status }
      : {}),
  }

  const list = useProfessionalVerificationList(config.resource, query)
  const act = useProfessionalVerificationAction(config.resource)

  const rows = useMemo(() => list.data?.data ?? [], [list.data])
  const meta = list.data?.meta
  const pages = meta ? Math.max(1, Math.ceil(meta.total / meta.perPage)) : 1
  const tiles = useMemo(
    () => summarizeProfessionalVerification(rows, meta, config),
    [config, meta, rows]
  )
  const filtered = Boolean(filters.search || filters.status)

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center gap-3">
        {config.searchable === false ? null : (
          <SearchBar
            value={search}
            onChange={(event) => {
              setSearch(event.target.value)
              setPage(1)
            }}
            placeholder={`Search ${config.title.toLowerCase()}`}
            aria-label={`Search ${config.title.toLowerCase()}`}
            className="sm:max-w-sm"
          />
        )}
        {config.statusField && config.statusOptions?.length ? (
          <NativeSelect
            aria-label="Status"
            value={status}
            onChange={(event) => {
              setStatus(event.target.value)
              setPage(1)
            }}
            className={FILTER}
          >
            <NativeSelectOption value="">Any status</NativeSelectOption>
            {config.statusOptions.map((option) => (
              <NativeSelectOption key={option} value={option}>
                {humanize(option)}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        ) : null}
        <div className="ml-auto flex items-center gap-2">
          <Button
            size="sm"
            variant="ghost"
            className={cn(PILL, "bg-muted/60")}
            onClick={() => void list.refetch()}
          >
            Refresh
          </Button>
        </div>
      </div>

      {list.isPending ? (
        <LoadingGrid />
      ) : list.isError ? (
        <ErrorState
          title={`${config.title} could not be loaded`}
          description={explain(list.error)}
          onRetry={() => void list.refetch()}
        />
      ) : (
        <>
          <MotionList
            as="div"
            className="grid gap-4 sm:grid-cols-[repeat(auto-fit,minmax(11rem,1fr))]"
          >
            {tiles.map((tile) => (
              <MotionItem key={tile.label} as="div" className="h-full">
                <StatCard
                  className="h-full"
                  label={tile.label}
                  value={tile.value}
                  icon={tile.icon}
                />
              </MotionItem>
            ))}
          </MotionList>

          {rows.length === 0 ? (
            <EmptyState
              icon="file-text"
              className="rounded-3xl bg-muted/40"
              title={
                filtered
                  ? "Nothing matches those filters."
                  : `No ${config.title.toLowerCase()} yet.`
              }
              description={
                filtered
                  ? "Clear the search or pick another status to see more records."
                  : "Records appear here as soon as the platform has some to show."
              }
              action={
                filtered ? (
                  <Button
                    size="sm"
                    variant="outline"
                    className={PILL}
                    onClick={() => {
                      setSearch("")
                      setStatus("")
                      setPage(1)
                    }}
                  >
                    Clear filters
                  </Button>
                ) : undefined
              }
            />
          ) : (
            <MotionList as="div" className={GRID}>
              {rows.map((row) => {
                const actions = visibleProfessionalVerificationActions(
                  config.actions ?? [],
                  row
                )
                return (
                  <MotionItem key={row.id} as="div" className="h-full">
                    <Card className="h-full rounded-3xl transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 motion-reduce:transition-none">
                      <CardHeader>
                        <div className="flex items-start justify-between gap-3">
                          <CardTitle className="min-w-0 text-base leading-6 font-semibold tracking-tight break-words">
                            {titleOf(row, config.titleField)}
                          </CardTitle>
                          <RowStatus
                            row={row}
                            statusField={config.statusField}
                          />
                        </div>
                      </CardHeader>
                      <CardContent className="flex-1 space-y-4">
                        <RowFacts
                          row={row}
                          skip={[config.titleField, config.statusField]}
                        />
                        {actions.length ? (
                          <div className="flex flex-wrap items-center gap-2">
                            {actions.map((item) => (
                              <Button
                                key={item.label}
                                size="sm"
                                variant={
                                  item.tone === "destructive"
                                    ? "destructive"
                                    : "outline"
                                }
                                className={PILL}
                                disabled={act.isPending}
                                onClick={() => {
                                  if (
                                    item.confirm &&
                                    !window.confirm(item.confirm)
                                  )
                                    return
                                  act.mutate({
                                    id: row.id,
                                    verb: item.verb,
                                    method: item.method,
                                    body: professionalVerificationActionBody(
                                      row,
                                      item
                                    ),
                                  })
                                }}
                              >
                                {item.label}
                              </Button>
                            ))}
                          </div>
                        ) : null}
                      </CardContent>
                    </Card>
                  </MotionItem>
                )
              })}
            </MotionList>
          )}

          {meta && pages > 1 ? (
            <nav
              aria-label="Pages"
              className="flex flex-wrap items-center justify-between gap-3 rounded-3xl bg-muted/40 px-5 py-3 text-sm text-muted-foreground shadow-sm shadow-foreground/5"
            >
              <span>
                Page {meta.page} of {pages} ·{" "}
                {meta.total.toLocaleString("en-GB")} in total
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
        </>
      )}
    </div>
  )
}
