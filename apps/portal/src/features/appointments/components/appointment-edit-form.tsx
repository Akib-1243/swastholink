"use client"

import { appointmentVisitTypes } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useUpdateAppointment } from "../hooks/use-appointment-actions"
import type { AppointmentVisitType } from "../types/patient-appointment"
import { visitTypeLabels } from "../utils/appointment-display"

/** Changes the reason and visit type. The time is changed by rescheduling. */
export function AppointmentEditForm({
  appointmentId,
  version,
  reason,
  visitType,
}: {
  readonly appointmentId: string
  readonly version: number
  readonly reason: string | null
  readonly visitType: AppointmentVisitType
}) {
  const router = useRouter()
  const [draftReason, setDraftReason] = useState(reason ?? "")
  const [draftType, setDraftType] = useState<AppointmentVisitType>(visitType)
  const [message, setMessage] = useState<string | null>(null)
  const [failed, setFailed] = useState(false)
  const update = useUpdateAppointment()

  async function onSubmit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setMessage(null)
    setFailed(false)
    try {
      await update.mutateAsync({
        id: appointmentId,
        version,
        reason: draftReason.trim() === "" ? null : draftReason.trim(),
        visitType: draftType,
      })
      setMessage("Your changes are saved.")
      router.refresh()
    } catch {
      setFailed(true)
      setMessage(
        "Your changes could not be saved. The appointment may have changed; reload and try again."
      )
    }
  }

  return (
    <form onSubmit={onSubmit} className="space-y-4">
      <div className="space-y-2">
        <Label htmlFor="appointment-visit-type">Type of visit</Label>
        <NativeSelect
          id="appointment-visit-type"
          value={draftType}
          onChange={(event) =>
            setDraftType(event.target.value as AppointmentVisitType)
          }
          className="w-full"
        >
          {appointmentVisitTypes.map((type) => (
            <NativeSelectOption key={type} value={type}>
              {visitTypeLabels[type]}
            </NativeSelectOption>
          ))}
        </NativeSelect>
      </div>
      <div className="space-y-2">
        <Label htmlFor="appointment-reason">Reason for the visit</Label>
        <Textarea
          id="appointment-reason"
          value={draftReason}
          maxLength={1000}
          onChange={(event) => setDraftReason(event.target.value)}
          aria-describedby="appointment-reason-hint"
        />
        <p
          id="appointment-reason-hint"
          className="text-sm text-muted-foreground"
        >
          Only your doctor reads this. Do not use it for emergencies.
        </p>
      </div>
      <Button
        loading={update.isPending}
        type="submit"
        disabled={update.isPending}
        className="min-h-11 sm:min-h-8"
      >
        {update.isPending ? "Saving..." : "Save changes"}
      </Button>
      {message ? (
        <p
          role="status"
          className={
            failed
              ? "text-sm text-destructive"
              : "text-sm text-muted-foreground"
          }
        >
          {message}
        </p>
      ) : null}
    </form>
  )
}
