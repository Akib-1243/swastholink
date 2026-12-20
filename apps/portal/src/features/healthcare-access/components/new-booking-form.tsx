"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { Textarea } from "@swastholink/ui/components/textarea"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { useCreateBooking } from "../hooks/use-create-booking"

export function NewBookingForm({
  patientId,
  offerings,
}: {
  readonly patientId: string
  readonly offerings: readonly {
    readonly id: string
    readonly name: string
  }[]
}) {
  const router = useRouter()
  const create = useCreateBooking()
  const [offeringId, setOfferingId] = useState(offerings[0]?.id ?? "")
  const [note, setNote] = useState("")
  const [problem, setProblem] = useState("")
  const [created, setCreated] = useState(false)

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (create.isPending) return
    setProblem("")
    setCreated(false)

    if (offeringId === "") {
      setProblem("Choose the service you want to book.")
      return
    }

    try {
      await create.mutateAsync({
        patientId,
        serviceOfferingId: offeringId,
        patientNote: note.trim() === "" ? null : note,
      })
      setCreated(true)
      setNote("")
      router.refresh()
    } catch (error) {
      if (error instanceof ApiError && error.status === 422) {
        setProblem("That booking was not accepted. Choose another service.")
      } else if (
        error instanceof ApiError &&
        (error.status === 401 || error.status === 419)
      ) {
        setProblem("Your session expired. Sign in again to book.")
      } else {
        setProblem("The booking could not be made. Please try again.")
      }
    }
  }

  if (offerings.length === 0) {
    return (
      <p className="rounded-xl bg-muted/30 bg-muted/40 p-4 text-sm text-muted-foreground">
        No services are being offered at the moment, so there is nothing to book
        yet.
      </p>
    )
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle>
          <h2 className="text-base font-semibold">Book a service</h2>
        </CardTitle>
        <CardDescription>
          The provider will confirm the booking and get back to you.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <form className="space-y-5" onSubmit={submit} aria-label="New booking">
          <div className="space-y-2">
            <Label htmlFor="booking-offering">Service</Label>
            <NativeSelect
              id="booking-offering"
              name="serviceOfferingId"
              value={offeringId}
              onChange={(event) => setOfferingId(event.target.value)}
              required
              className="min-h-11 w-full sm:min-h-9"
            >
              {offerings.map((offering) => (
                <NativeSelectOption key={offering.id} value={offering.id}>
                  {offering.name}
                </NativeSelectOption>
              ))}
            </NativeSelect>
          </div>

          <div className="space-y-2">
            <Label htmlFor="booking-note">Note for the provider</Label>
            <Textarea
              id="booking-note"
              name="patientNote"
              value={note}
              onChange={(event) => setNote(event.target.value)}
              maxLength={2000}
              rows={4}
              className="min-h-24"
              aria-describedby="booking-note-hint"
            />
            <p id="booking-note-hint" className="text-sm text-muted-foreground">
              Optional. Say what you need, and when suits you.
            </p>
          </div>

          {problem && (
            <p
              role="alert"
              className="flex items-start gap-2 rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
            >
              <icons.alert
                className="mt-0.5 size-4 shrink-0"
                aria-hidden="true"
              />
              {problem}
            </p>
          )}
          {created && (
            <StatusBanner
              tone="success"
              title="Your booking was sent to the provider."
            />
          )}

          <Button
            loading={create.isPending}
            type="submit"
            disabled={create.isPending}
            className="min-h-11 w-full sm:min-h-8 sm:w-auto"
          >
            {create.isPending ? "Sending..." : "Send booking"}
          </Button>
        </form>
      </CardContent>
    </Card>
  )
}
