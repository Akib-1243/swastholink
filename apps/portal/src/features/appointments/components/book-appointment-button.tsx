"use client"

import { Button } from "@swastholink/ui/components/button"
import { Checkbox } from "@swastholink/ui/components/checkbox"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Textarea } from "@swastholink/ui/components/textarea"
import {
  appointmentVisitTypes,
  type RecordSharing,
} from "@swastholink/contracts"
import Link from "next/link"
// This router starts the top loading bar on push and replace.
import { useRouter } from "nextjs-toploader/app"
import { useState } from "react"
import { routes } from "@/config/routes"
import type { AppointmentVisitType } from "../types/patient-appointment"
import type { ScheduleSlot } from "../types/schedule-slot"
import { useBookAppointment } from "../hooks/use-book-appointment"
import {
  formatAppointmentTime,
  visitTypeLabels,
} from "../utils/appointment-display"

/** What the server says really happened to the optional record share. */
const sharingSentences = {
  not_requested: "",
  granted: " The clinic can now read your health record.",
  already_shared: " The clinic can now read your health record.",
  existing_limited:
    " You already share a narrower set of records with this clinic, so that consent was left unchanged.",
} as const satisfies Record<RecordSharing, string>

/**
 * Books one time. The "share my health record" box starts unticked; only the
 * patient's own tick lets the clinic read their record, and they can revoke it
 * later on the consent page.
 */
export function BookAppointmentButton({
  slot,
}: {
  readonly slot: ScheduleSlot
}) {
  const router = useRouter()
  const [shareRecord, setShareRecord] = useState(false)
  const [reason, setReason] = useState("")
  const [visitType, setVisitType] = useState<AppointmentVisitType>("first")
  const [message, setMessage] = useState<string | null>(null)
  const [failed, setFailed] = useState(false)
  const book = useBookAppointment()
  const shareId = `share-record-${slot.id}`

  async function onClick() {
    setMessage(null)
    setFailed(false)
    try {
      const booked = await book.mutateAsync({
        slotId: slot.id,
        shareRecord,
        visitType,
        ...(reason.trim() === "" ? {} : { reason: reason.trim() }),
      })
      const outcome =
        booked.status === "confirmed"
          ? "Your appointment is confirmed."
          : "Your appointment request has been sent. The clinic still needs to confirm it."
      setMessage(`${outcome}${sharingSentences[booked.recordSharing]}`)
      router.push(routes.appointments.detail(booked.id))
    } catch {
      setFailed(true)
      setMessage(
        "That time could not be booked. It may have just been taken. Please choose another."
      )
    }
  }

  return (
    <div className="space-y-3">
      <div className="grid gap-4 rounded-2xl bg-muted/20 bg-muted/40 p-4 sm:grid-cols-2">
        <div className="space-y-1">
          <Label htmlFor={`visit-type-${slot.id}`}>Type of visit</Label>
          <NativeSelect
            id={`visit-type-${slot.id}`}
            value={visitType}
            onChange={(event) =>
              setVisitType(event.target.value as AppointmentVisitType)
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
        <div className="space-y-1 sm:col-span-2">
          <Label htmlFor={`reason-${slot.id}`}>
            Reason for the visit (optional)
          </Label>
          <Textarea
            id={`reason-${slot.id}`}
            value={reason}
            maxLength={1000}
            onChange={(event) => setReason(event.target.value)}
          />
        </div>
      </div>
      <div className="flex items-start gap-3 rounded-2xl border border-primary/25 bg-primary/5 p-4">
        <Checkbox
          id={shareId}
          checked={shareRecord}
          onCheckedChange={(checked) => setShareRecord(checked === true)}
          aria-describedby={`${shareId}-hint`}
          className="mt-0.5 size-5 shrink-0"
        />
        <div className="space-y-1">
          <Label htmlFor={shareId} className="font-medium">
            Share my health record with this clinic
          </Label>
          <p id={`${shareId}-hint`} className="text-sm text-muted-foreground">
            The clinic can read your prescriptions, allergies, reports and other
            records until 90 days after the visit (at most one year from now).
            If you already share records with this clinic, that consent is left
            as it is. You can stop sharing any time in{" "}
            <Link className="underline" href={routes.settings.consent}>
              consent settings
            </Link>
            .
          </p>
        </div>
      </div>
      <Button
        loading={book.isPending}
        type="button"
        onClick={onClick}
        disabled={book.isPending}
        className="min-h-11 w-full sm:min-h-8 sm:w-auto"
      >
        {book.isPending
          ? "Booking..."
          : `Book ${formatAppointmentTime(slot.startsAt)}`}
      </Button>
      {message ? (
        <p
          role="status"
          className={
            failed
              ? "rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
              : "rounded-lg bg-muted/40 px-3 py-2 text-sm text-muted-foreground"
          }
        >
          {message}
        </p>
      ) : null}
    </div>
  )
}
