"use client"

import { useState, type FormEvent } from "react"
import Link from "next/link"
import type { DocumentFilters } from "@swastholink/contracts"
import { Button, buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import { usePatientDocuments } from "../hooks/use-patient-documents"
import { documentFiltersSchema } from "../schemas/document-filters"
import {
  documentDate,
  documentScanMessages,
  documentTypeNames,
} from "../utils/document-display"
import { DocumentQueryProvider } from "./document-query-provider"

function DocumentList() {
  const FileIcon = icons["file-text"]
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
    <div className="space-y-6">
      <div className="flex justify-end">
        <Link
          href="/documents/upload"
          className={cn(buttonVariants(), "min-h-11 w-full sm:w-auto")}
        >
          Upload a document
        </Link>
      </div>
      <Card className="border border-border/70 bg-card/90 shadow-sm">
        <CardHeader>
          <CardTitle>
            <h2 className="text-lg font-semibold">Filter documents</h2>
          </CardTitle>
          <CardDescription>
            Narrow the list by file type, status, or upload date.
          </CardDescription>
        </CardHeader>
        <CardContent>
          <form
            onSubmit={applyFilters}
            className="grid items-end gap-4 sm:grid-cols-2 lg:grid-cols-5"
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
                <NativeSelectOption value="archived">
                  Archived
                </NativeSelectOption>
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
            <Button
              type="submit"
              variant="outline"
              className="min-h-11 w-full"
            >
              Apply filters
            </Button>
          </form>
        </CardContent>
      </Card>
      {filterError && (
        <p
          role="alert"
          className="rounded-xl border border-destructive/30 bg-destructive/5 p-4 text-sm text-destructive"
        >
          {filterError}
        </p>
      )}
      {documents.isPending && (
        <p
          role="status"
          className="rounded-xl border border-border/70 bg-card/80 p-4 text-sm text-muted-foreground"
        >
          Loading documents…
        </p>
      )}
      {documents.isError && (
        <div className="space-y-3 rounded-xl border border-destructive/30 bg-destructive/5 p-4">
          <p role="alert" className="text-sm text-destructive">
            Documents could not be loaded.
          </p>
          <Button
            variant="outline"
            onClick={() => void documents.refetch()}
            className="min-h-11"
          >
            Try again
          </Button>
        </div>
      )}
      {documents.data?.items.length === 0 && (
        <p
          role="status"
          className="rounded-xl border border-dashed border-border bg-muted/30 p-8 text-center text-sm text-muted-foreground"
        >
          No documents match these filters.
        </p>
      )}
      {!!documents.data?.items.length && (
        <ul className="grid gap-3">
          {documents.data.items.map((item) => (
            <li key={item.id}>
              <Card className="border border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none">
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                  <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <FileIcon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 space-y-2">
                    <CardTitle>
                      <h2 className="break-words text-lg font-semibold leading-snug">
                        <Link
                          href={"/documents/" + item.id}
                          className="rounded-sm underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                        >
                          {item.title}
                        </Link>
                      </h2>
                    </CardTitle>
                    <CardDescription className="flex flex-wrap gap-x-3 gap-y-1">
                      <span>{documentTypeNames[item.content_type]}</span>
                      <span>{documentDate(item)}</span>
                      <span>{documentScanMessages[item.scan_status]}</span>
                    </CardDescription>
                  </div>
                </CardHeader>
              </Card>
            </li>
          ))}
        </ul>
      )}
      {documents.data && documents.data.last_page > 1 && (
        <nav
          aria-label="Document pages"
          className="flex flex-wrap items-center gap-3"
        >
          <Button
            variant="outline"
            className="min-h-11"
            disabled={documents.data.page <= 1}
            onClick={() =>
              setFilters({ ...filters, page: (filters.page ?? 1) - 1 })
            }
          >
            Previous
          </Button>
          <span className="text-sm text-muted-foreground">
            Page {documents.data.page} of {documents.data.last_page}
          </span>
          <Button
            variant="outline"
            className="min-h-11"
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
