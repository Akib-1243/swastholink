"use client"

import { useRef, useState, type FormEvent } from "react"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import { useDocumentUpload } from "../hooks/use-document-upload"
import { documentUploadSchema } from "../schemas/document-upload"
import { DocumentQueryProvider } from "./document-query-provider"

const receiptMessages = {
  pending:
    "Your document was uploaded. It stays private while it waits for a safety check.",
  clean: "Your document passed its safety check.",
  infected: "Your document failed its safety check and cannot be opened.",
  failed: "The safety check could not finish. Your document remains locked.",
}

function DocumentUploadForm() {
  const upload = useDocumentUpload()
  const key = useRef<string>(null)
  const [validationError, setValidationError] = useState("")

  function resetFeedback() {
    key.current = null
    upload.reset()
    setValidationError("")
  }

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (upload.isPending) return

    const form = event.currentTarget
    const file = form.elements.namedItem("file")
    const values = documentUploadSchema.safeParse({
      title: new FormData(form).get("title"),
      file: file instanceof HTMLInputElement ? file.files?.[0] : undefined,
    })
    if (!values.success) {
      setValidationError(
        values.error.issues[0]?.message ?? "Check the upload form."
      )
      return
    }

    setValidationError("")
    key.current ??= crypto.randomUUID()
    upload.mutate({ ...values.data, key: key.current })
  }

  const error = validationError || upload.error?.message

  return (
    <form onSubmit={submit} onChange={resetFeedback} className="space-y-4">
      <fieldset disabled={upload.isPending} className="space-y-4">
        <div className="space-y-2">
          <Label htmlFor="document-title">Document title</Label>
          <Input id="document-title" name="title" required maxLength={255} />
        </div>
        <div className="space-y-2">
          <Label htmlFor="document-file">File</Label>
          <Input
            id="document-file"
            name="file"
            type="file"
            accept=".pdf,.png,.jpeg,.jpg"
            aria-describedby="document-file-help"
            required
          />
          <p id="document-file-help" className="text-sm text-muted-foreground">
            PDF, PNG or JPEG. Maximum 10 MiB.
          </p>
        </div>
        <Button type="submit" disabled={upload.isSuccess}>
          {upload.isPending ? "Uploading…" : "Upload document"}
        </Button>
      </fieldset>
      {upload.isPending && (
        <p role="status">Uploading your document. Keep this page open.</p>
      )}
      {error && (
        <p role="alert" className="text-destructive">
          {error}
        </p>
      )}
      {upload.data && (
        <p role="status">{receiptMessages[upload.data.scan_status]}</p>
      )}
    </form>
  )
}

export function DocumentUpload() {
  return (
    <DocumentQueryProvider>
      <DocumentUploadForm />
    </DocumentQueryProvider>
  )
}
