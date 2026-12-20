"use client"

import { ApiError } from "@swastholink/api-client"
import type {
  DiagnosticTest,
  HealthcareService,
  Specialty,
} from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Switch } from "@swastholink/ui/components/switch"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useState, type FormEvent } from "react"
import {
  useCatalogSearch,
  useSaveCatalogDetails,
} from "../hooks/use-catalog-details"
import {
  serviceDetailsSchema,
  specialtyDetailsSchema,
  testDetailsSchema,
} from "../schemas/catalog-details"
import type { DetailedCatalog, DetailedEntry } from "../types/catalog-details"

const TITLES: Record<DetailedCatalog, string> = {
  specialty: "Speciality details shown to patients",
  test: "Test details shown to patients",
  service: "Service details shown to patients",
}

function failure(error: unknown) {
  if (error instanceof ApiError) {
    if (error.status === 409)
      return "Someone changed this entry meanwhile. Pick it again and retry."
    if (error.status === 423)
      return "Confirm your password in the catalogue editor above, then try again."
    if (error.fieldErrors)
      return Object.values(error.fieldErrors).flat().join(" ") || error.message
    return error.message
  }
  return "The details could not be saved."
}

/**
 * Edits the patient-facing fields of one catalogue entry: description, icon,
 * common problems and order for specialities; sample, LOINC, imaging and
 * preparation for tests; description and icon for services.
 */
export function CatalogDetailsEditor({
  kind,
}: {
  readonly kind: DetailedCatalog
}) {
  const [search, setSearch] = useState("")
  const [selectedId, setSelectedId] = useState("")
  const entries = useCatalogSearch(kind, search)
  const parents = useCatalogSearch(kind, "")
  const selected =
    entries.data?.find((entry) => entry.id === selectedId) ?? null

  return (
    <section
      aria-labelledby={`details-${kind}`}
      className="space-y-4 rounded-3xl border border-border bg-card p-5"
    >
      <h2 id={`details-${kind}`} className="text-base font-semibold">
        {TITLES[kind]}
      </h2>
      <div className="flex flex-wrap items-end gap-3">
        <label className="grid gap-1 text-sm">
          Find
          <Input
            value={search}
            placeholder="Name"
            onChange={(event) => setSearch(event.target.value)}
          />
        </label>
        <label className="grid gap-1 text-sm">
          Entry
          <NativeSelect
            value={selectedId}
            onChange={(event) => setSelectedId(event.target.value)}
          >
            <NativeSelectOption value="">Choose…</NativeSelectOption>
            {(entries.data ?? []).map((entry) => (
              <NativeSelectOption key={entry.id} value={entry.id}>
                {entry.name}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </label>
      </div>
      {selected ? (
        <DetailsForm
          key={`${selected.id}:${selected.version}`}
          kind={kind}
          entry={selected}
          parents={(parents.data ?? []).filter(
            (entry) => entry.id !== selected.id
          )}
        />
      ) : (
        <p className="text-sm text-muted-foreground">
          Choose an entry to edit what patients see about it.
        </p>
      )}
    </section>
  )
}

function DetailsForm({
  kind,
  entry,
  parents,
}: {
  kind: DetailedCatalog
  entry: DetailedEntry
  parents: readonly DetailedEntry[]
}) {
  const save = useSaveCatalogDetails(kind)
  const specialty = entry as Specialty
  const test = entry as DiagnosticTest
  const service = entry as HealthcareService
  const [values, setValues] = useState({
    description:
      (kind === "specialty" ? specialty.description : service.description) ??
      "",
    iconKey: (kind === "specialty" ? specialty.iconKey : service.iconKey) ?? "",
    commonProblems: (specialty.commonProblems ?? []).join("\n"),
    position:
      specialty.position === null || specialty.position === undefined
        ? ""
        : String(specialty.position),
    parentId: specialty.parentId ?? "",
    specimenType: test.specimenType ?? "",
    loincCode: test.loincCode ?? "",
    isImaging: Boolean(test.isImaging),
    preparation: test.preparation ?? "",
  })
  const [error, setError] = useState("")
  const set = (name: keyof typeof values) => (value: string | boolean) =>
    setValues((current) => ({ ...current, [name]: value }))

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed =
      kind === "specialty"
        ? specialtyDetailsSchema.safeParse(values)
        : kind === "test"
          ? testDetailsSchema.safeParse(values)
          : serviceDetailsSchema.safeParse(values)
    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? "Check the fields.")
      return
    }
    setError("")
    save.mutate(
      { entry, details: parsed.data },
      { onError: (problem) => setError(failure(problem)) }
    )
  }

  return (
    <form onSubmit={submit} className="grid gap-4 sm:grid-cols-2">
      {kind !== "test" ? (
        <>
          <label className="grid gap-1 text-sm sm:col-span-2">
            Description
            <Textarea
              rows={3}
              maxLength={2000}
              value={values.description}
              onChange={(event) => set("description")(event.target.value)}
            />
          </label>
          <label className="grid gap-1 text-sm">
            Icon name
            <Input
              value={values.iconKey}
              placeholder="heart"
              maxLength={40}
              onChange={(event) => set("iconKey")(event.target.value)}
            />
          </label>
        </>
      ) : null}
      {kind === "specialty" ? (
        <>
          <label className="grid gap-1 text-sm">
            Order on the site (0 first)
            <Input
              inputMode="numeric"
              value={values.position}
              onChange={(event) =>
                set("position")(event.target.value.replace(/\D/g, ""))
              }
            />
          </label>
          <label className="grid gap-1 text-sm">
            Part of
            <NativeSelect
              value={values.parentId}
              onChange={(event) => set("parentId")(event.target.value)}
            >
              <NativeSelectOption value="">No parent</NativeSelectOption>
              {parents.map((parent) => (
                <NativeSelectOption key={parent.id} value={parent.id}>
                  {parent.name}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </label>
          <label className="grid gap-1 text-sm sm:col-span-2">
            Common problems, one per line (also found by search)
            <Textarea
              rows={5}
              value={values.commonProblems}
              onChange={(event) => set("commonProblems")(event.target.value)}
            />
          </label>
        </>
      ) : null}
      {kind === "test" ? (
        <>
          <label className="grid gap-1 text-sm">
            Sample type
            <Input
              value={values.specimenType}
              placeholder="Blood"
              maxLength={80}
              onChange={(event) => set("specimenType")(event.target.value)}
            />
          </label>
          <label className="grid gap-1 text-sm">
            LOINC code
            <Input
              value={values.loincCode}
              placeholder="2345-7"
              onChange={(event) => set("loincCode")(event.target.value)}
            />
          </label>
          <label className="flex items-center justify-between gap-3 rounded-lg bg-muted/40 p-3 text-sm sm:col-span-2">
            Imaging or scan (no sample)
            <Switch
              checked={values.isImaging}
              onCheckedChange={(checked) => set("isImaging")(checked)}
            />
          </label>
          <label className="grid gap-1 text-sm sm:col-span-2">
            How to prepare
            <Textarea
              rows={4}
              maxLength={2000}
              value={values.preparation}
              placeholder="Fast for 8–10 hours. Water is fine."
              onChange={(event) => set("preparation")(event.target.value)}
            />
          </label>
        </>
      ) : null}
      <div className="flex flex-wrap items-center gap-3 sm:col-span-2">
        <Button type="submit" disabled={save.isPending}>
          {save.isPending ? "Saving…" : "Save details"}
        </Button>
        {save.isSuccess ? (
          <p role="status" className="text-sm text-primary">
            Saved.
          </p>
        ) : null}
        {error ? (
          <p role="alert" className="text-sm text-destructive">
            {error}
          </p>
        ) : null}
      </div>
    </form>
  )
}
