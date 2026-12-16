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

function DocumentDetail({ id }: { id: string }) {
  const query = usePatientDocument(id)
  const archive = useArchiveDocument(id)
  const [confirm, setConfirm] = useState(false)

  if (query.isPending) return <p role="status">Loading document…</p>
  if (query.isError) {
    return (
      <div className="space-y-2">
        <p role="alert">{query.error.message}</p>
        <Button variant="outline" onClick={() => void query.refetch()}>
          Try again
        </Button>
      </div>
    )
  }

  const document = query.data

  return (
    <section className="space-y-4">
      <h2 className="text-lg font-semibold break-words">{document.title}</h2>
      <dl className="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
        <dt>Type</dt>
        <dd>{documentTypeNames[document.content_type]}</dd>
        <dt>Uploaded</dt>
        <dd>{documentDate(document)}</dd>
        <dt>Status</dt>
        <dd>{document.status === "archived" ? "Archived" : "Active"}</dd>
        <dt>Safety check</dt>
        <dd>{documentScanMessages[document.scan_status]}</dd>
      </dl>
      <div className="flex flex-wrap gap-3">
        {document.scan_status === "clean" && (
          <a
            href={"/api/v1/documents/" + document.id + "/download"}
            className={buttonVariants()}
          >
            Download document
          </a>
        )}
        {document.status === "active" && (
          <AlertDialog open={confirm} onOpenChange={setConfirm}>
            <AlertDialogTrigger render={<Button variant="outline" />}>
              Archive document
            </AlertDialogTrigger>
            <AlertDialogContent>
              <AlertDialogHeader>
                <AlertDialogTitle>Archive this document?</AlertDialogTitle>
                <AlertDialogDescription>
                  The document moves to your archived list. The file stays in
                  private storage.
                </AlertDialogDescription>
              </AlertDialogHeader>
              <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <AlertDialogAction
                  disabled={archive.isPending}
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
                <p role="alert" className="text-destructive">
                  {archive.error.message}
                </p>
              )}
            </AlertDialogContent>
          </AlertDialog>
        )}
        <Link
          href="/documents"
          className={buttonVariants({ variant: "ghost" })}
        >
          Back to documents
        </Link>
      </div>
      {archive.isSuccess && <p role="status">Document archived.</p>}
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
