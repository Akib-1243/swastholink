"use client"

import Link from "next/link"
import { useParams } from "next/navigation"
import { useEffect, useState, type ReactNode } from "react"
import { apiClient } from "@/lib/api/client"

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
export const input =
  "block w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900"
export const button =
  "rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 disabled:opacity-50"
export const link = "font-semibold text-teal-700 hover:underline"
export const grid = "grid gap-3 sm:grid-cols-2"
export const card =
  "space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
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
    <section className="mx-auto max-w-6xl space-y-5 p-4 text-sm text-slate-700 sm:p-6">
      <h1 className="text-2xl font-bold tracking-tight text-slate-900">
        {title}
      </h1>
      {children}
    </section>
  )
}
function message(error: unknown) {
  const e = error as { status?: number; fieldErrors?: Record<string, string[]> }
  switch (e?.status) {
    case 401:
    case 419:
      return "Your session expired. Sign in again."
    case 403:
      return "Access denied. Check workspace permissions and patient consent."
    case 404:
      return "This record is unavailable."
    case 409:
      return "The record changed or conflicts with an existing entry. Refresh before retrying."
    case 422:
      return (
        Object.values(e.fieldErrors ?? {})
          .flat()
          .join(" ") || "Check the required fields and dates."
      )
    case 423:
      return "Confirm your password in Account and try again."
    case 429:
      return "Too many requests. Please wait before retrying."
    default:
      return "Request failed. Refresh to check the latest data."
  }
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
  const [revision, setRevision] = useState(0)
  const [saved, setSaved] = useState(false)
  const key = JSON.stringify(query)
  const request = path + key + revision
  const [result, setResult] = useState<
    { request: string; data: T } | { request: string; error: string }
  >()
  const refresh = () => {
    setSaved(true)
    setRevision((n) => n + 1)
  }
  useEffect(() => {
    const controller = new AbortController()
    apiClient.transport
      .get<T>("/api/v1/" + path, {
        query: JSON.parse(key),
        signal: controller.signal,
      })
      .then((data) => {
        if (!controller.signal.aborted) setResult({ request, data })
      })
      .catch((error) => {
        if (!controller.signal.aborted)
          setResult({ request, error: message(error) })
      })
    return () => controller.abort()
  }, [path, key, request])
  if (!result || result.request !== request)
    return <p role="status">Loading…</p>
  if ("error" in result)
    return (
      <p role="alert">
        {result.error}{" "}
        <button
          type="button"
          className={link}
          onClick={() => setRevision((n) => n + 1)}
        >
          Retry
        </button>
      </p>
    )
  return (
    <>
      {saved && (
        <p role="status" className="text-sm font-medium text-teal-700">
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
                <button className={link} onClick={refresh}>
                  Refresh
                </button>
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
                <button
                  className={button}
                  disabled={page === 1}
                  onClick={() => setPage(page - 1)}
                >
                  Previous
                </button>
                Page {page}
                <button
                  className={button}
                  disabled={page * meta.perPage >= meta.total}
                  onClick={() => setPage(page + 1)}
                >
                  Next
                </button>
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
}) {
  const [pending, setPending] = useState(false)
  const [error, setError] = useState("")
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
        setPending(true)
        setError("")
        try {
          await apiClient.transport.request(
            patch ? "PATCH" : "POST",
            "/api/v1/" + path,
            {
              body: { ...(transform ? transform(fields) : fields), ...body },
              query,
            }
          )
          form.reset()
          refresh()
        } catch (e) {
          setError(message(e))
        } finally {
          setPending(false)
        }
      }}
    >
      {children && (
        <fieldset disabled={pending} className={grid}>
          {children}
        </fieldset>
      )}
      <button disabled={pending} className={button}>
        {pending ? "Saving…" : label}
      </button>
      {error && (
        <p role="alert" className="text-red-700">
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
        <select {...props}>
          <option value="">Select…</option>
          {options.map((o) => (
            <option key={o} value={o}>
              {o.replaceAll("_", " ")}
            </option>
          ))}
        </select>
      ) : type === "textarea" ? (
        <textarea {...props} />
      ) : (
        <input {...props} type={type} />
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
            <input type="hidden" name="patientId" value={patient.id} />
          </p>
        )}
      </Read>
    )
  return (
    <div className="space-y-2 sm:col-span-2">
      <div className="flex gap-2">
        <input
          aria-label="Patient name"
          className={input}
          placeholder="Search patients by name"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
        />
        <button
          type="button"
          className={link}
          onClick={() => setTerm(search.trim())}
        >
          Search
        </button>
      </div>
      <Read<Page<Patient>>
        path="patients"
        query={{ workspaceId, search: term || undefined, perPage: 50 }}
      >
        {(page) => (
          <label>
            Patient
            <select required name="patientId" className={input} defaultValue="">
              <option value="">Select patient</option>
              {page.data.map((p) => (
                <option key={p.id} value={p.id}>
                  {p.displayName} · {p.id}
                </option>
              ))}
            </select>
            {page.meta.total > 50 &&
              "Showing the first 50. Refine your search."}
          </label>
        )}
      </Read>
    </div>
  )
}
