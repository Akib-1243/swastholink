"use client"

import { Button } from "@swastholink/ui/components/button"
import { Label } from "@swastholink/ui/components/label"
import {
  RadioGroup,
  RadioGroupItem,
} from "@swastholink/ui/components/radio-group"
// This router starts the top loading bar on push and replace.
import { useRouter } from "nextjs-toploader/app"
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
      <div className="space-y-2">
        <Label id="reschedule-slot-label">Choose a new time</Label>
        <RadioGroup
          aria-labelledby="reschedule-slot-label"
          value={chosen}
          onValueChange={(value) => setChosen(value as string)}
          className="flex flex-wrap gap-2"
        >
          {slots.map((slot) => (
            <Label
              key={slot.id}
              className="flex min-h-11 cursor-pointer items-center gap-2 px-3 font-normal sm:min-h-8"
            >
              <RadioGroupItem value={slot.id} />
              {formatAppointmentTime(slot.startsAt)}
            </Label>
          ))}
        </RadioGroup>
      </div>
      <Button
        loading={reschedule.isPending}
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
