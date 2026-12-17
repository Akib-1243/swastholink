"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import {
  useCancelAppointment,
  useConfirmAppointment,
} from "../hooks/use-appointment-actions"

export function AppointmentActions({
  appointmentId,
  version,
  status,
}: {
  readonly appointmentId: string
  readonly version: number
  readonly status: "pending" | "confirmed" | "cancelled"
}) {
  const router = useRouter()
  const [pending, setPending] = useState(false)
  const [message, setMessage] = useState<string | null>(null)
  const cancel = useCancelAppointment()
  const confirm = useConfirmAppointment()

  async function run(action: () => Promise<unknown>, ok: string) {
    setPending(true)
    setMessage(null)
    try {
      await action()
      setMessage(ok)
      router.refresh()
    } catch {
      setMessage(
        "The appointment could not be changed. Please try again in a moment."
      )
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="space-y-2">
      <div className="flex flex-wrap gap-2">
        {status === "pending" ? (
          <Button
            type="button"
            onClick={() =>
              run(
                () => confirm.mutateAsync({ id: appointmentId, version }),
                "Your appointment is confirmed."
              )
            }
            disabled={pending}
            className="min-h-11 sm:min-h-8"
          >
            {pending ? "Working..." : "Confirm"}
          </Button>
        ) : null}

        {status !== "cancelled" ? (
          <Button
            type="button"
            variant="outline"
            onClick={() =>
              run(
                () => cancel.mutateAsync({ id: appointmentId, version }),
                "Your appointment has been cancelled."
              )
            }
            disabled={pending}
            className="min-h-11 sm:min-h-8"
          >
            {pending ? "Working..." : "Cancel"}
          </Button>
        ) : null}
      </div>

      {message ? (
        <p role="status" className="text-sm text-muted-foreground">
          {message}
        </p>
      ) : null}
    </div>
  )
}
