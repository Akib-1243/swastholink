"use client"

import { useState } from "react"
import Link from "next/link"
import {
  Alert,
  AlertAction,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from "@swastholink/ui/components/alert-dialog"
import { Badge } from "@swastholink/ui/components/badge"
import { Button, buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import {
  useArchiveDocument,
  usePatientDocument,
} from "../hooks/use-patient-documents"
import {
  documentDate,
  documentScanMessages,
  documentTypeNames,
} from "../utils/document-display"
import { DocumentQueryProvider } from "./document-query-provider"
import { DocumentExtractionPanel } from "./document-extraction"

const FileIcon = icons["file-text"]

function Detail({
  label,
  children,
}: {
  readonly label: string
  readonly children: React.ReactNode
}) {
  return (
    <div className="/70 min-w-0 space-y-1 rounded-xl bg-muted/30 bg-muted/40 p-4">
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

function DocumentDetail({ id }: { id: string }) {
  const query = usePatientDocument(id)
  const archive = useArchiveDocument(id)
  const [confirm, setConfirm] = useState(false)

  if (query.isPending) {
    return (
      <div role="status" aria-label="Loading" className="space-y-3">
        <Skeleton aria-hidden="true" className="h-56 w-full" />
        <span className="sr-only">Loading document…</span>
      </div>
    )
  }
  if (query.isError) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This document could not be loaded</AlertTitle>
        <AlertDescription>{query.error.message}</AlertDescription>
        <AlertAction>
          <Button
            variant="outline"
            size="sm"
            onClick={() => void query.refetch()}
            className="min-h-11"
          >
            Try again
          </Button>
        </AlertAction>
      </Alert>
    )
  }

  const document = query.data

  return (
    <section className="space-y-5">
      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <FileIcon className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-1">
            <CardTitle>
              <h2 className="text-xl leading-snug font-semibold break-words">
                {document.title}
              </h2>
            </CardTitle>
            <CardDescription>
              Document details and safety check.
            </CardDescription>
          </div>
        </CardHeader>
        <CardContent className="space-y-5">
          <dl className="grid gap-3 sm:grid-cols-2">
            <Detail label="Type">
              {documentTypeNames[document.content_type]}
            </Detail>
            <Detail label="Uploaded">{documentDate(document)}</Detail>
            <Detail label="Status">
              <Badge
                variant={document.status === "archived" ? "outline" : "default"}
              >
                {document.status === "archived" ? "Archived" : "Active"}
              </Badge>
            </Detail>
            <Detail label="Safety check">
              {documentScanMessages[document.scan_status]}
            </Detail>
          </dl>
          <div className="flex flex-wrap gap-2">
            {document.scan_status === "clean" && (
              <a
                href={"/api/v1/documents/" + document.id + "/download"}
                className={cn(buttonVariants(), "min-h-11")}
              >
                <icons.download aria-hidden="true" />
                Download document
              </a>
            )}
            {document.status === "active" && (
              <AlertDialog open={confirm} onOpenChange={setConfirm}>
                <AlertDialogTrigger
                  render={
                    <Button
                      loading={archive.isPending}
                      variant="outline"
                      className="min-h-11"
                    />
                  }
                >
                  Archive document
                </AlertDialogTrigger>
                <AlertDialogContent>
                  <AlertDialogHeader>
                    <AlertDialogTitle>Archive this document?</AlertDialogTitle>
                    <AlertDialogDescription>
                      The document moves to your archived list. The file stays
                      in private storage.
                    </AlertDialogDescription>
                  </AlertDialogHeader>
                  <AlertDialogFooter>
                    <AlertDialogCancel className="min-h-11">
                      Cancel
                    </AlertDialogCancel>
                    <AlertDialogAction
                      disabled={archive.isPending}
                      className="min-h-11"
                      onClick={() =>
                        archive.mutate(document.version, {
                          onSuccess: () => setConfirm(false),
                        })
                      }
                    >
                      {archive.isPending ? "Archiving…" : "Confirm archive"}
                    </AlertDialogAction>
                  </AlertDialogFooter>
                  {archive.error && (
                    <p role="alert" className="text-sm text-destructive">
                      {archive.error.message}
                    </p>
                  )}
                </AlertDialogContent>
              </AlertDialog>
            )}
            <Link
              href="/documents"
              className={cn(buttonVariants({ variant: "ghost" }), "min-h-11")}
            >
              Back to documents
            </Link>
          </div>
          {archive.isSuccess && (
            <StatusBanner tone="success" title="Document archived." />
          )}
        </CardContent>
      </Card>
      {document.scan_status === "clean" &&
        document.status === "active" &&
        document.content_type !== "application/pdf" && (
          <DocumentExtractionPanel id={document.id} />
        )}
    </section>
  )
}

export function PatientDocumentDetail({ id }: { id: string }) {
  return (
    <DocumentQueryProvider>
      <DocumentDetail id={id} />
    </DocumentQueryProvider>
  )
}
