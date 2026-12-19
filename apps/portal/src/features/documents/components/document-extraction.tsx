"use client"

import { useEffect, useRef, useState } from "react"
import { ReviewedText } from "./reviewed-text"
import type { DocumentExtraction } from "@swastholink/contracts"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Label } from "@swastholink/ui/components/label"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { Textarea } from "@swastholink/ui/components/textarea"
import { icons } from "@swastholink/ui/icons"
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

  if (query.isPending) {
    return (
      <div role="status" aria-label="Loading" className="space-y-2">
        <Skeleton aria-hidden="true" className="h-64 w-full" />
        <span className="sr-only">Loading original image…</span>
      </div>
    )
  }
  if (query.isError) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>The original preview could not be loaded.</AlertTitle>
      </Alert>
    )
  }

  return (
    <div className="space-y-3 rounded-2xl border border-border bg-muted/20 p-4">
      <p className="text-sm font-medium">Original image</p>
      <img
        ref={image}
        alt="Original uploaded image"
        className="max-h-96 max-w-full rounded-xl border border-border bg-background object-contain"
      />
    </div>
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
    <div className="space-y-3 rounded-2xl border border-border bg-muted/20 p-4">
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
          className="min-h-11"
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
          className="min-h-11"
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
    <Card
      aria-labelledby="document-extraction-heading"
    >
      <CardHeader>
        <CardTitle>
          <h3
            id="document-extraction-heading"
            className="text-base leading-snug font-semibold"
          >
            Synthetic text extraction
          </h3>
        </CardTitle>
        <CardDescription>
          A suggested reading of the uploaded image that you confirm before it
          is kept.
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        {latest.isPending && (
          <div role="status" aria-label="Checking" className="space-y-2">
            <Skeleton aria-hidden="true" className="h-12 w-full" />
            <span className="sr-only">
              Checking text extraction availability…
            </span>
          </div>
        )}
        {latest.isError && (
          <p className="text-sm text-muted-foreground">
            Text extraction is currently unavailable for this document.
          </p>
        )}
        {latest.isSuccess && !output && (
          <Button
            variant="outline"
            disabled={start.isPending}
            className="min-h-11"
            onClick={() => start.mutate()}
          >
            {start.isPending ? "Reading original image…" : "Suggest text"}
          </Button>
        )}
        {start.isError && (
          <Alert variant="destructive">
            <icons.alert aria-hidden="true" />
            <AlertTitle>The text suggestion could not be generated.</AlertTitle>
            <AlertDescription>
              You can still download the original document.
            </AlertDescription>
          </Alert>
        )}
        {review.isError && (
          <Alert variant="destructive">
            <icons.alert aria-hidden="true" />
            <AlertTitle>The review could not be saved.</AlertTitle>
            <AlertDescription>
              Refresh the document and try again.
            </AlertDescription>
          </Alert>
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
          <p
            role="status"
            className="rounded-xl border border-border bg-muted/30 p-4 text-sm"
          >
            Text suggestion rejected.
          </p>
        )}
      </CardContent>
    </Card>
  )
}
