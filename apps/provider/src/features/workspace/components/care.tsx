"use client"
import {
  ListSkeleton,
  LoadingRegion,
} from "@swastholink/ui/components/skeleton-patterns"
import { Input } from "@swastholink/ui/components/input"
import { Textarea } from "@swastholink/ui/components/textarea"
import { NativeSelect } from "@swastholink/ui/components/native-select"
import { Button } from "@swastholink/ui/components/button"

import Link from "next/link"
import { useParams } from "next/navigation"
import { useState, type ReactNode } from "react"
import {
  useProviderRead,
  useProviderSave,
} from "../hooks/use-provider-requests"

export type Query = Record<string, string | number | undefined>
export type Page<T> = {
  data: T[]
  meta: { total: number; page: number; perPage: number }
}
export type Patient = {
  id: string
  displayName: string
  access: string
  birthDate?: string
  administrativeGender?: string
}
export const input = "w-full min-w-0"
export const button = "font-semibold"
export const link = "font-semibold text-primary hover:underline"
export const grid = "grid gap-3 sm:grid-cols-2"
export const card = "space-y-3 rounded-md border border-border bg-card p-5"
export function useScope() {
  const { workspaceId, patientId } = useParams<{
    workspaceId: string
    patientId?: string
  }>()
  return { workspaceId, patientId, base: "/w/" + workspaceId }
}
export function moment(value: string) {
  return (
    new Date(value).toLocaleString("en-GB", {
      dateStyle: "medium",
      timeStyle: "short",
      timeZone: "Asia/Dhaka",
    }) + " Dhaka"
  )
}
export function Panel({
  title,
  children,
}: {
  title: string
  children: ReactNode
}) {
  return (
    <section aria-label={title} className="min-w-0 space-y-5 text-sm">
      <h2 className="sr-only">{title}</h2>
      {children}
    </section>
  )
}
export function Read<T>({
  path,
  query = {},
  children,
}: {
  path: string
  query?: Query
  children: (data: T, refresh: () => void) => ReactNode
}) {
  const { result, request, saved, refresh, retry } = useProviderRead<T>(
    path,
    query
  )
  // A new request never shows the old answer: on care screens the old rows
  // may belong to another patient or filter.
  if (!result || result.request !== request)
    return (
      <LoadingRegion>
        <ListSkeleton rows={4} />
      </LoadingRegion>
    )
  if ("error" in result)
    return (
      <p role="alert">
        {result.error}{" "}
        <Button variant="link" type="button" className={link} onClick={retry}>
          Retry
        </Button>
      </p>
    )
  return (
    <>
      {saved && (
        <p role="status" className="text-sm font-medium text-primary">
          Up to date
        </p>
      )}
      {children(result.data, refresh)}
    </>
  )
}

export function List<T extends { id: string }>({
  path,
  query = {},
  children,
  tools,
  empty = "No matching records.",
  detail = false,
}: {
  path: string
  query?: Query
  children: (row: T, refresh: () => void) => ReactNode
  tools?: (refresh: () => void) => ReactNode
  empty?: string
  detail?: boolean
}) {
  const [page, setPage] = useState(1)
  return (
    <Read<Page<T> | T>
      path={path}
      query={detail ? query : { ...query, page, perPage: 10 }}
    >
      {(result, refresh) => {
        const rows = "data" in result ? result.data : [result]
        const meta = "meta" in result ? result.meta : null
        return (
          <div className="space-y-4">
            {tools?.(refresh)}
            {meta && (
              <div className="flex items-center justify-between">
                <span>{meta.total} records</span>
                <Button
                  type="button"
                  variant="link"
                  className={link}
                  onClick={refresh}
                >
                  Refresh
                </Button>
              </div>
            )}
            {rows.length === 0 && <p className={card}>{empty}</p>}
            {rows.map((row) => (
              <article key={row.id} className={card + " break-words"}>
                {children(row, refresh)}
              </article>
            ))}
            {meta && (page > 1 || meta.total > meta.perPage) && (
              <div className="flex items-center gap-4">
                <Button
                  type="button"
                  className={button}
                  disabled={page === 1}
                  onClick={() => setPage(page - 1)}
                >
                  Previous
                </Button>
                Page {page}
                <Button
                  type="button"
                  className={button}
                  disabled={page * meta.perPage >= meta.total}
                  onClick={() => setPage(page + 1)}
                >
                  Next
                </Button>
              </div>
            )}
          </div>
        )
      }}
    </Read>
  )
}
export function Save({
  path,
  label,
  children,
  body = {},
  query,
  patch = false,
  refresh,
  transform,
  confirm,
  onSuccess,
}: {
  path: string
  label: string
  children?: ReactNode
  body?: Record<string, unknown>
  query?: Query
  patch?: boolean
  refresh: () => void
  transform?: (fields: Record<string, string>) => Record<string, unknown>
  confirm?: string
  onSuccess?: (data: unknown) => void
}) {
  const { pending, error, save } = useProviderSave()
  return (
    <form
      className="space-y-3"
      onSubmit={async (event) => {
        event.preventDefault()
        if (pending || (confirm && !window.confirm(confirm))) return
        const form = event.currentTarget
        const fields: Record<string, string> = {}
        new FormData(form).forEach((v, k) => {
          const text = String(v).trim()
          if (text) fields[k] = text
        })
        await save(async (request) => {
          const data = await request(
            patch ? "PATCH" : "POST",
            "/api/v1/" + path,
            {
              body: { ...(transform ? transform(fields) : fields), ...body },
              query,
            }
          )
          form.reset()
          onSuccess?.(data)
          refresh()
        })
      }}
    >
      {children && (
        <fieldset disabled={pending} className={grid}>
          {children}
        </fieldset>
      )}
      <Button
        loading={pending}
        type="submit"
        disabled={pending}
        className={button}
      >
        {pending ? "Saving…" : label}
      </Button>
      {error && (
        <p role="alert" className="text-destructive">
          {error}
        </p>
      )}
    </form>
  )
}
export function Field({
  name,
  label,
  options,
  value,
  type = "text",
  optional = false,
}: {
  name: string
  label: string
  options?: string[]
  value?: string
  type?: string
  optional?: boolean
}) {
  const props = {
    name,
    required: !optional,
    defaultValue: value ?? "",
    className: input,
  }
  return (
    <label className="block space-y-1 font-medium">
      {label}
      {options ? (
        <NativeSelect {...props}>
          <option value="">Select…</option>
          {options.map((o) => (
            <option key={o} value={o}>
              {o.replaceAll("_", " ")}
            </option>
          ))}
        </NativeSelect>
      ) : type === "textarea" ? (
        <Textarea {...props} />
      ) : (
        <Input {...props} type={type} />
      )}
    </label>
  )
}
export function PatientLink({ id }: { id: string }) {
  const { base } = useScope()
  return (
    <Link className={link} href={base + "/patients/" + id + "/profile"}>
      Patient {id}
    </Link>
  )
}
export function PatientPicker() {
  const { workspaceId, patientId } = useScope()
  const [search, setSearch] = useState("")
  const [term, setTerm] = useState("")
  if (patientId)
    return (
      <Read<Patient>
        path={"patients/" + encodeURIComponent(patientId)}
        query={{ workspaceId }}
      >
        {(patient) => (
          <p>
            {patient.displayName}
            <Input type="hidden" name="patientId" value={patient.id} />
          </p>
        )}
      </Read>
    )
  return (
    <div className="space-y-2 sm:col-span-2">
      <div className="flex gap-2">
        <Input
          aria-label="Patient name"
          className={input}
          placeholder="Search patients by name"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
        />
        <Button
          variant="link"
          type="button"
          className={link}
          onClick={() => setTerm(search.trim())}
        >
          Search
        </Button>
      </div>
      <Read<Page<Patient>>
        path="patients"
        query={{ workspaceId, search: term || undefined, perPage: 50 }}
      >
        {(page) => (
          <label>
            Patient
            <NativeSelect
              required
              name="patientId"
              className={input}
              defaultValue=""
            >
              <option value="">Select patient</option>
              {page.data.map((p) => (
                <option key={p.id} value={p.id}>
                  {p.displayName} · {p.id}
                </option>
              ))}
            </NativeSelect>
            {page.meta.total > 50 &&
              "Showing the first 50. Refine your search."}
          </label>
        )}
      </Read>
    </div>
  )
}
