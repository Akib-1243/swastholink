"use client"

import { Button } from "@swastholink/ui/components/button"
import { useRouter } from "next/navigation"
import { useState } from "react"
import { routes } from "@/config/routes"
import { useRescheduleAppointment } from "../hooks/use-appointment-actions"
import type { ScheduleSlot } from "../types/schedule-slot"
import { formatAppointmentTime } from "../utils/appointment-display"

/** Moves the appointment to one of the professional's other open times. */
export function RescheduleSlotPicker({
  appointmentId,
  version,
  slots,
}: {
  readonly appointmentId: string
  readonly version: number
  readonly slots: readonly ScheduleSlot[]
}) {
  const router = useRouter()
  const [chosen, setChosen] = useState<string | null>(null)
  const [message, setMessage] = useState<string | null>(null)
  const reschedule = useRescheduleAppointment()

  async function onMove() {
    if (chosen === null) {
      return
    }
    setMessage(null)
    try {
      const moved = await reschedule.mutateAsync({
        id: appointmentId,
        version,
        slotId: chosen,
      })
      router.push(routes.appointments.detail(moved.id))
      router.refresh()
    } catch {
      setMessage(
        "The appointment could not be moved. That time may have just been taken; choose another."
      )
    }
  }

  return (
    <div className="space-y-3">
      <fieldset className="space-y-2">
        <legend className="text-sm font-medium">Choose a new time</legend>
        <div className="flex flex-wrap gap-2">
          {slots.map((slot) => (
            <label
              key={slot.id}
              className="flex min-h-11 cursor-pointer items-center gap-2 rounded-md border px-3 text-sm has-[:checked]:border-primary sm:min-h-8"
            >
              <input
                type="radio"
                name="reschedule-slot"
                value={slot.id}
                checked={chosen === slot.id}
                onChange={() => setChosen(slot.id)}
              />
              {formatAppointmentTime(slot.startsAt)}
            </label>
          ))}
        </div>
      </fieldset>
      <Button
        type="button"
        onClick={onMove}
        disabled={chosen === null || reschedule.isPending}
        className="min-h-11 sm:min-h-8"
      >
        {reschedule.isPending ? "Moving..." : "Move to this time"}
      </Button>
      {message ? (
        <p role="status" className="text-sm text-destructive">
          {message}
        </p>
      ) : null}
    </div>
  )
}
