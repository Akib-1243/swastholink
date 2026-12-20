"use client"

import { Alert, AlertDescription } from "@swastholink/ui/components/alert"
import { Button } from "@swastholink/ui/components/button"
import { useState } from "react"
import { QueryProvider } from "@/providers/query-provider"
import { useGeneratePassport } from "../hooks/use-generate-passport"

function GenerateButton({ patientId }: { readonly patientId: string }) {
  const [confirming, setConfirming] = useState(false)
  const request = useGeneratePassport(patientId)
  if (!confirming || request.isSuccess) {
    return (
      <Button
        size="sm"
        onClick={() => {
          request.reset()
          setConfirming(true)
        }}
      >
        Generate passport
      </Button>
    )
  }
  return (
    <div className="space-y-3">
      <p className="text-sm">
        Generate a new snapshot from your currently available health records?
      </p>
      {request.isError ? (
        <Alert variant="destructive">
          <AlertDescription>
            The passport could not be generated.
          </AlertDescription>
        </Alert>
      ) : null}
      <div className="flex gap-2">
        <Button
          loading={request.isPending}
          size="sm"
          disabled={request.isPending}
          onClick={() => request.mutate()}
        >
          {request.isPending ? "Generating…" : "Confirm"}
        </Button>
        <Button
          size="sm"
          variant="outline"
          disabled={request.isPending}
          onClick={() => setConfirming(false)}
        >
          Cancel
        </Button>
      </div>
    </div>
  )
}

export function GeneratePassportForm({
  patientId,
}: {
  readonly patientId: string
}) {
  return (
    <QueryProvider>
      <GenerateButton patientId={patientId} />
    </QueryProvider>
  )
}
