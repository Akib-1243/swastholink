"use client"

import { useParams } from "next/navigation"
import { useMemo, useState } from "react"
import { ActionButton } from "@/components/shared/action-button"
import { EntryForm, type FormValues } from "@/components/shared/entry-form"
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
import {
  Card,
  CardContent,
  CardFooter,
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
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { cn } from "@swastholink/ui/lib/utils"
import {
  usePatientRecordsAction,
  usePatientRecordsCreate,
  usePatientRecordsList,
} from "../hooks/use-patient-records-records"
import { validatePatientRecordsCreate } from "../schemas/patient-records-schema"
import type {
  PatientRecordsBoardConfig,
  PatientRecordsRow,
} from "../types/records"
import {
  patientRecordsActionBody,
  createPatientRecordsBody,
  summarizePatientRecords,
  visiblePatientRecordsActions,
} from "../utils/patient-records-utils"

const PAGE_SIZE = 12
const PILL = "rounded-full"
const FILTER = "w-auto rounded-full bg-muted/60 shadow-sm shadow-foreground/5"
const GRID = "grid gap-4 md:grid-cols-2 xl:grid-cols-3"

function RowStatus({
  row,
  statusField,
}: {
  readonly row: PatientRecordsRow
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
  readonly row: PatientRecordsRow
  readonly skip: readonly (string | undefined)[]
}) {
  const facts = factsSlice(row, skip)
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

function factsSlice(
  row: PatientRecordsRow,
  skip: readonly (string | undefined)[]
): readonly (readonly [string, string | number | boolean])[] {
  return Object.entries(row)
    .filter(
      (entry): entry is [string, string | number | boolean] =>
        entry[0] !== "id" &&
        !skip.includes(entry[0]) &&
        ["string", "number", "boolean"].includes(typeof entry[1])
    )
    .slice(0, 6)
}

function LoadingGrid() {
  return (
    <div role="status" aria-label="Loading" className={GRID}>
      {[0, 1, 2, 3, 4, 5].map((key) => (
        <Skeleton key={key} className="h-44 w-full rounded-3xl" />
      ))}
    </div>
  )
}

/**
 * The patient records register: search and status filter, summary cards, staggered
 * record cards with their actions, an optional create form and paging.
 */
export function PatientRecordsBoard({
  config,
}: {
  readonly config: PatientRecordsBoardConfig
}) {
  const params = useParams<{ workspaceId?: string; patientId?: string }>()
  const workspaceId = params?.workspaceId
  const patientId = params?.patientId
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState("")
  const [status, setStatus] = useState("")
  const [creating, setCreating] = useState(false)
  const [notice, setNotice] = useState("")
  const [formError, setFormError] = useState("")

  const term = search.trim()
  const query = {
    ...(workspaceId ? { workspaceId } : {}),
    ...(config.patientScoped && patientId ? { patientId } : {}),
    ...config.query,
    page,
    perPage: PAGE_SIZE,
    ...(config.searchable === false || !term ? {} : { search: term }),
    ...(config.statusField && status ? { [config.statusField]: status } : {}),
  }

  const list = usePatientRecordsList(config.resource, query)
  const create = usePatientRecordsCreate(config.resource)
  const act = usePatientRecordsAction(config.resource)

  const rows = useMemo(() => list.data?.data ?? [], [list.data])
  const meta = list.data?.meta
  const pages = meta ? Math.max(1, Math.ceil(meta.total / meta.perPage)) : 1
  const tiles = useMemo(
    () => summarizePatientRecords(rows, meta, config),
    [config, meta, rows]
  )
  const filtered = Boolean(term || status)
  const canCreate = Boolean(config.fields?.length) && !config.readOnly

  async function submitCreate(values: FormValues) {
    const checked = validatePatientRecordsCreate(config.fields ?? [], values)
    if (!checked.ok) {
      setFormError(checked.message)
      return
    }
    setFormError("")
    await create.mutateAsync(
      createPatientRecordsBody(workspaceId, config, checked.values)
    )
    setCreating(false)
    setNotice(
      `${config.singular.charAt(0).toUpperCase()}${config.singular.slice(1)} created.`
    )
    setPage(1)
    void list.refetch()
  }

  const base = `/w/${workspaceId ?? ""}`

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
          {canCreate ? (
            <Button
              size="sm"
              className={PILL}
              aria-expanded={creating}
              onClick={() => {
                setCreating((open) => !open)
                setNotice("")
                setFormError("")
              }}
            >
              {creating ? "Close form" : `Add ${config.singular}`}
            </Button>
          ) : null}
        </div>
      </div>

      {creating && canCreate ? (
        <SectionCard
          title={`New ${config.singular}`}
          description="Required fields are marked; the server checks the rest."
        >
          {formError ? (
            <StatusBanner tone="error" title={formError} className="border-0" />
          ) : null}
          <EntryForm
            fields={config.fields ?? []}
            submitLabel={`Create ${config.singular}`}
            onSubmit={submitCreate}
            onCancel={() => setCreating(false)}
          />
        </SectionCard>
      ) : null}

      {notice ? (
        <StatusBanner tone="success" title={notice} className="border-0" />
      ) : null}

      {list.isPending ? (
        <LoadingGrid />
      ) : list.isError ? (
        <ErrorState
          title={`${config.title} could not be loaded`}
          description={
            list.error instanceof Error
              ? list.error.message
              : "The request could not be completed."
          }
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
              icon="history"
              className="rounded-3xl bg-muted/40"
              title={
                filtered
                  ? "Nothing matches those filters."
                  : `No ${config.title.toLowerCase()} yet.`
              }
              description={
                filtered
                  ? "Clear the search or pick another status to see more records."
                  : (config.empty ??
                    "Records appear here as soon as one is added.")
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
                ) : canCreate ? (
                  <Button
                    size="sm"
                    className={PILL}
                    onClick={() => setCreating(true)}
                  >
                    Add {config.singular}
                  </Button>
                ) : undefined
              }
            />
          ) : (
            <MotionList as="div" className={GRID}>
              {rows.map((row) => {
                const actions = visiblePatientRecordsActions(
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
                      <CardContent className="flex-1">
                        <RowFacts
                          row={row}
                          skip={[config.titleField, config.statusField]}
                        />
                      </CardContent>
                      <CardFooter className="flex flex-wrap items-center gap-2">
                        {config.detailBase ? (
                          <ButtonLink
                            href={`${base}${config.detailBase}/${encodeURIComponent(row.id)}`}
                            size="sm"
                            variant="ghost"
                            className={cn(PILL, "bg-muted/60")}
                          >
                            Open
                          </ButtonLink>
                        ) : null}
                        {actions.map((item) => (
                          <ActionButton
                            key={item.label}
                            label={item.label}
                            confirm={item.confirm}
                            variant={
                              item.tone === "destructive"
                                ? "destructive"
                                : "outline"
                            }
                            onDone={() => void list.refetch()}
                            action={() =>
                              act.mutateAsync({
                                id: row.id,
                                verb: item.verb,
                                method: item.method,
                                body: patientRecordsActionBody(
                                  workspaceId,
                                  row,
                                  item
                                ),
                              })
                            }
                          />
                        ))}
                      </CardFooter>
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
