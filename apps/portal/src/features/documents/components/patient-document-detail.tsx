"use client"

import { useState } from "react"
import Link from "next/link"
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
import { Button, buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Badge } from "@swastholink/ui/components/badge"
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

function DocumentDetail({ id }: { id: string }) {
  const query = usePatientDocument(id)
  const archive = useArchiveDocument(id)
  const [confirm, setConfirm] = useState(false)

  if (query.isPending) {
    return (
      <p
        role="status"
        className="rounded-xl border border-border/70 bg-card/80 p-4 text-sm text-muted-foreground"
      >
        Loading document…
      </p>
    )
  }
  if (query.isError) {
    return (
      <div className="space-y-3 rounded-xl border border-destructive/30 bg-destructive/5 p-4">
        <p role="alert" className="text-sm text-destructive">
          {query.error.message}
        </p>
        <Button
          variant="outline"
          onClick={() => void query.refetch()}
          className="min-h-11"
        >
          Try again
        </Button>
      </div>
    )
  }

  const document = query.data

  return (
    <section className="space-y-5">
      <Card className="border border-border/70 bg-card/90 shadow-sm">
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
            <FileIcon className="size-5" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-2">
            <CardTitle>
              <h2 className="break-words text-xl font-semibold leading-snug">
                {document.title}
              </h2>
            </CardTitle>
            <CardDescription>Document details and safety check.</CardDescription>
          </div>
        </CardHeader>
        <CardContent className="space-y-5">
          <dl className="grid gap-3 sm:grid-cols-2">
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Type</dt>
              <dd className="break-words font-medium">
                {documentTypeNames[document.content_type]}
              </dd>
            </div>
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Uploaded</dt>
              <dd className="break-words font-medium">
                {documentDate(document)}
              </dd>
            </div>
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Status</dt>
              <dd>
                <Badge
                  variant={
                    document.status === "archived" ? "outline" : "default"
                  }
                >
                  {document.status === "archived" ? "Archived" : "Active"}
                </Badge>
              </dd>
            </div>
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Safety check</dt>
              <dd className="break-words font-medium">
                {documentScanMessages[document.scan_status]}
              </dd>
            </div>
          </dl>
          <div className="flex flex-wrap gap-2">
            {document.scan_status === "clean" && (
              <a
                href={"/api/v1/documents/" + document.id + "/download"}
                className={cn(buttonVariants(), "min-h-11")}
              >
                Download document
              </a>
            )}
            {document.status === "active" && (
              <AlertDialog open={confirm} onOpenChange={setConfirm}>
                <AlertDialogTrigger
                  render={<Button variant="outline" className="min-h-11" />}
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
              className={cn(
                buttonVariants({ variant: "ghost" }),
                "min-h-11"
              )}
            >
              Back to documents
            </Link>
          </div>
          {archive.isSuccess && (
            <p
              role="status"
              className="rounded-xl border border-border/70 bg-muted/30 p-4 text-sm"
            >
              Document archived.
            </p>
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
