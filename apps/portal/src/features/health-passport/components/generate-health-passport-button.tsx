"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useGenerateHealthPassport } from "../hooks/use-generate-health-passport"

export function GenerateHealthPassportButton({
  patientId,
}: {
  readonly patientId: string
}) {
  const router = useRouter()
  const generate = useGenerateHealthPassport(patientId)
  const [message, setMessage] = useState<string | null>(null)

  async function onClick() {
    setMessage(null)
    try {
      await generate.mutateAsync()
      setMessage("Your health passport has been updated.")
      router.refresh()
    } catch {
      setMessage(
        "Your health passport could not be updated. Please try again in a moment."
      )
    }
  }

  return (
    <div className="space-y-2">
      <Button
        loading={generate.isPending}
        type="button"
        onClick={onClick}
        disabled={generate.isPending}
        className="min-h-11 sm:min-h-8"
      >
        {generate.isPending ? "Updating..." : "Update passport"}
      </Button>
      {message ? (
        <p role="status" className="text-sm text-muted-foreground">
          {message}
        </p>
      ) : null}
    </div>
  )
}
