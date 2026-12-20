"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { useCancelAppointment } from "../hooks/use-appointment-actions"

/**
 * Cancels the patient's own appointment, after a second press. Nothing is
 * deleted: the appointment stays in the history, marked cancelled.
 */
export function AppointmentActions({
  appointmentId,
}: {
  readonly appointmentId: string
}) {
  const router = useRouter()
  const [asking, setAsking] = useState(false)
  const [message, setMessage] = useState<string | null>(null)
  const [failed, setFailed] = useState(false)
  const cancel = useCancelAppointment()

  async function onConfirm() {
    setMessage(null)
    setFailed(false)
    try {
      await cancel.mutateAsync({
        id: appointmentId,
        reasonCode: "patient_request",
      })
      setAsking(false)
      setMessage("Your appointment has been cancelled.")
      router.refresh()
    } catch {
      setFailed(true)
      setMessage(
        "The appointment could not be cancelled. It may have started or changed. Reload and try again."
      )
    }
  }

  return (
    <div className="space-y-2">
      {asking ? (
        <div className="flex flex-wrap items-center gap-2">
          <span className="text-sm">Cancel this appointment?</span>
          <Button
            loading={cancel.isPending}
            type="button"
            variant="destructive"
            onClick={onConfirm}
            disabled={cancel.isPending}
            className="min-h-11 sm:min-h-8"
          >
            {cancel.isPending ? "Cancelling..." : "Yes, cancel"}
          </Button>
          <Button
            type="button"
            variant="outline"
            onClick={() => setAsking(false)}
            disabled={cancel.isPending}
            className="min-h-11 sm:min-h-8"
          >
            Keep it
          </Button>
        </div>
      ) : (
        <Button
          type="button"
          variant="outline"
          onClick={() => setAsking(true)}
          className="min-h-11 sm:min-h-8"
        >
          Cancel appointment
        </Button>
      )}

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
    </div>
  )
}
