"use client"

import { useEffect, useRef, useState } from "react"
import { ReviewedText } from "./reviewed-text"
import type { DocumentExtraction } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Label } from "@swastholink/ui/components/label"
import { Textarea } from "@swastholink/ui/components/textarea"
import {
  useDocumentExtraction,
  useDocumentPreview,
} from "../hooks/use-document-extraction"

/* eslint-disable @next/next/no-img-element -- The authenticated original is a local blob and cannot use the image optimizer. */
function DocumentOriginal({ id }: { id: string }) {
  const query = useDocumentPreview(id)
  const image = useRef<HTMLImageElement>(null)

  useEffect(() => {
    if (!query.data || !image.current) return
    const url = URL.createObjectURL(query.data)
    const element = image.current
    element.src = url
    return () => {
      element.removeAttribute("src")
      URL.revokeObjectURL(url)
    }
  }, [query.data])

  if (query.isPending) return <p role="status">Loading original image…</p>
  if (query.isError)
    return <p role="alert">The original preview could not be loaded.</p>

  return (
    <img
      ref={image}
      alt="Original uploaded image"
      className="max-h-96 max-w-full rounded-md border object-contain"
    />
  )
}

/* eslint-enable @next/next/no-img-element */

function DocumentReview({
  output,
  pending,
  save,
}: {
  output: DocumentExtraction
  pending: boolean
  save: (decision: "approved" | "rejected", corrected?: string) => void
}) {
  const [text, setText] = useState(output.suggestion ?? "")
  const corrected = text.trim()

  return (
    <div className="space-y-3">
      <Label htmlFor="document-suggestion">OCR suggestion</Label>
      <Textarea
        id="document-suggestion"
        maxLength={12000}
        value={text}
        disabled={pending}
        onChange={(event) => setText(event.target.value)}
      />
      <p className="text-sm text-muted-foreground">
        Compare the suggested text with the original. Accepting it saves a
        review, without changing your health record.
      </p>
      <div className="flex flex-wrap gap-2">
        <Button
          disabled={pending || !corrected}
          onClick={() =>
            save(
              "approved",
              corrected === output.suggestion ? undefined : corrected
            )
          }
        >
          {corrected === output.suggestion ? "Accept text" : "Save correction"}
        </Button>
        <Button
          variant="outline"
          disabled={pending}
          onClick={() => save("rejected")}
        >
          Reject suggestion
        </Button>
      </div>
    </div>
  )
}

export function DocumentExtractionPanel({ id }: { id: string }) {
  const { latest, start, review } = useDocumentExtraction(id)
  const output = latest.data

  return (
    <section
      aria-labelledby="document-extraction-heading"
      className="space-y-3 border-t pt-4"
    >
      <h3 id="document-extraction-heading" className="font-semibold">
        Synthetic text extraction
      </h3>
      {latest.isPending && (
        <p role="status">Checking text extraction availability…</p>
      )}
      {latest.isError && (
        <p>Text extraction is currently unavailable for this document.</p>
      )}
      {latest.isSuccess && !output && (
        <Button
          variant="outline"
          disabled={start.isPending}
          onClick={() => start.mutate()}
        >
          {start.isPending ? "Reading original image…" : "Suggest text"}
        </Button>
      )}
      {start.isError && (
        <p role="alert">
          The text suggestion could not be generated. You can still download the
          original document.
        </p>
      )}
      {review.isError && (
        <p role="alert">
          The review could not be saved. Refresh the document and try again.
        </p>
      )}
      {output && output.review_status !== "rejected" && (
        <div className="grid gap-4 md:grid-cols-2">
          <DocumentOriginal id={id} />
          {output.review_status === "waiting" ? (
            <DocumentReview
              key={output.id}
              output={output}
              pending={review.isPending}
              save={(decision, corrected_text) =>
                review.mutate({
                  output_id: output.id,
                  version: output.version,
                  decision,
                  corrected_text,
                })
              }
            />
          ) : (
            output.review_status === "approved" &&
            output.suggestion && (
              <ReviewedText key={output.id} text={output.suggestion} />
            )
          )}
        </div>
      )}
      {output?.review_status === "rejected" && (
        <p role="status">Text suggestion rejected.</p>
      )}
    </section>
  )
}
