"use client"

import { useState, type FormEvent } from "react"
import Link from "next/link"
import type { DocumentFilters } from "@swastholink/contracts"
import { Button, buttonVariants } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { usePatientDocuments } from "../hooks/use-patient-documents"
import { documentFiltersSchema } from "../schemas/document-filters"
import {
  documentDate,
  documentScanMessages,
  documentTypeNames,
} from "../utils/document-display"
import { DocumentQueryProvider } from "./document-query-provider"

function DocumentList() {
  const [filters, setFilters] = useState<DocumentFilters>({ status: "active" })
  const [filterError, setFilterError] = useState("")
  const documents = usePatientDocuments(filters)

  function applyFilters(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = new FormData(event.currentTarget)
    const result = documentFiltersSchema.safeParse({
      content_type: form.get("content_type"),
      status: form.get("status"),
      from: form.get("from"),
      to: form.get("to"),
    })
    if (!result.success) {
      setFilterError(result.error.issues[0]?.message ?? "Check the filters.")
      return
    }
    setFilterError("")
    setFilters({
      content_type: result.data.content_type || undefined,
      status: result.data.status,
      from: result.data.from || undefined,
      to: result.data.to || undefined,
    })
  }

  return (
    <div className="space-y-4">
      <Link href="/documents/upload" className={buttonVariants()}>
        Upload a document
      </Link>
      <form
        onSubmit={applyFilters}
        className="flex flex-wrap items-end gap-3"
        aria-label="Filter documents"
      >
        <div className="space-y-2">
          <Label htmlFor="document-type">File type</Label>
          <NativeSelect id="document-type" name="content_type">
            <NativeSelectOption value="">All file types</NativeSelectOption>
            {Object.entries(documentTypeNames).map(([type, label]) => (
              <NativeSelectOption key={type} value={type}>
                {label}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </div>
        <div className="space-y-2">
          <Label htmlFor="document-status">Status</Label>
          <NativeSelect
            id="document-status"
            name="status"
            defaultValue="active"
          >
            <NativeSelectOption value="active">Active</NativeSelectOption>
            <NativeSelectOption value="archived">Archived</NativeSelectOption>
          </NativeSelect>
        </div>
        <div className="space-y-2">
          <Label htmlFor="document-date-from">Uploaded from</Label>
          <Input id="document-date-from" name="from" type="date" />
        </div>
        <div className="space-y-2">
          <Label htmlFor="document-date-to">Uploaded through</Label>
          <Input id="document-date-to" name="to" type="date" />
        </div>
        <Button type="submit" variant="outline">
          Apply filters
        </Button>
      </form>
      {filterError && (
        <p role="alert" className="text-destructive">
          {filterError}
        </p>
      )}
      {documents.isPending && <p role="status">Loading documents…</p>}
      {documents.isError && (
        <div className="space-y-2">
          <p role="alert">Documents could not be loaded.</p>
          <Button variant="outline" onClick={() => void documents.refetch()}>
            Try again
          </Button>
        </div>
      )}
      {documents.data?.items.length === 0 && (
        <p>No documents match these filters.</p>
      )}
      {!!documents.data?.items.length && (
        <ul className="divide-y rounded-md border">
          {documents.data.items.map((item) => (
            <li key={item.id} className="space-y-1 p-4">
              <Link
                href={"/documents/" + item.id}
                className="font-medium break-words underline"
              >
                {item.title}
              </Link>
              <p className="text-sm text-muted-foreground">
                {documentTypeNames[item.content_type]} · {documentDate(item)} ·{" "}
                {documentScanMessages[item.scan_status]}
              </p>
            </li>
          ))}
        </ul>
      )}
      {documents.data && documents.data.last_page > 1 && (
        <nav aria-label="Document pages" className="flex items-center gap-3">
          <Button
            variant="outline"
            disabled={documents.data.page <= 1}
            onClick={() =>
              setFilters({ ...filters, page: (filters.page ?? 1) - 1 })
            }
          >
            Previous
          </Button>
          <span>
            Page {documents.data.page} of {documents.data.last_page}
          </span>
          <Button
            variant="outline"
            disabled={documents.data.page >= documents.data.last_page}
            onClick={() =>
              setFilters({ ...filters, page: (filters.page ?? 1) + 1 })
            }
          >
            Next
          </Button>
        </nav>
      )}
    </div>
  )
}

export function PatientDocuments() {
  return (
    <DocumentQueryProvider>
      <DocumentList />
    </DocumentQueryProvider>
  )
}
