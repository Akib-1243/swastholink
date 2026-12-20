"use client"

import type { Professional } from "@swastholink/contracts"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { GovernanceAction } from "@/components/shared"
import { useProfessionalStatus } from "../hooks/use-professional-status"

/**
 * Takes a professional off the public site, or lets them back. A suspension
 * stays even when their credential is valid; restoring re-runs the credential check.
 */
export function ProfessionalStatusActions({
  profile,
}: {
  readonly profile: Professional
}) {
  const router = useRouter()
  const status = useProfessionalStatus(profile.id, profile.version)
  const [message, setMessage] = useState("")
  const suspended = profile.publicationStatus === "suspended"

  function done(text: string) {
    setMessage(text)
    router.refresh()
  }

  return (
    <section
      aria-label="Public listing decision"
      className="space-y-2 border-t border-border pt-4"
    >
      <p className="text-sm font-medium">
        {suspended ? "Suspended from the public site" : "Public listing"}
      </p>
      {suspended ? (
        <GovernanceAction
          label="Restore"
          defaultReason="resolved"
          onSubmit={status.restore}
          onDone={done}
        />
      ) : (
        <GovernanceAction
          label="Suspend"
          destructive
          defaultReason="policy_violation"
          confirmText={`Suspend ${profile.publicName}? Their public page and booking stop at once.`}
          onSubmit={status.suspend}
          onDone={done}
        />
      )}
      {message ? (
        <p role="status" className="text-sm text-primary">
          {message}
        </p>
      ) : null}
    </section>
  )
}
