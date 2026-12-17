"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import type { ScheduleSlot } from "../types/schedule-slot"
import { useBookAppointment } from "../hooks/use-book-appointment"
import { formatAppointmentTime } from "../utils/appointment-display"

export function BookAppointmentButton({
  patientId,
  slot,
}: {
  readonly patientId: string
  readonly slot: ScheduleSlot
}) {
  const router = useRouter()
  const [pending, setPending] = useState(false)
  const [message, setMessage] = useState<string | null>(null)
  const [failed, setFailed] = useState(false)
  const book = useBookAppointment()

  async function onClick() {
    setPending(true)
    setMessage(null)
    setFailed(false)
    try {
      await book.mutateAsync({ patientId, slotId: slot.id })
      setMessage("Your appointment is booked.")
      router.refresh()
    } catch {
      setFailed(true)
      setMessage(
        "That time could not be booked. It may have just been taken. Please choose another."
      )
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="space-y-2">
      <Button
        type="button"
        onClick={onClick}
        disabled={pending}
        className="min-h-11 w-full sm:min-h-8 sm:w-auto"
      >
        {pending ? "Booking..." : `Book ${formatAppointmentTime(slot.startsAt)}`}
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
    </div>
  )
}
