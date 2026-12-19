"use client"

import type {
  PlatformAppointment,
  PlatformBooking,
} from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import { NativeSelect } from "@swastholink/ui/components/native-select"
import { useState } from "react"
import { DirectoryPanel } from "@/components/shared"
import {
  useAppointmentOversight,
  useBookingOversight,
} from "../hooks/use-oversight"

const appointmentStatuses = {
  "": "All",
  requested: "Requested",
  pending: "Awaiting confirmation",
  confirmed: "Confirmed",
  checked_in: "Checked in",
  completed: "Completed",
  no_show: "No-show",
  cancelled: "Cancelled",
  declined: "Declined",
} as const

const bookingStatuses = {
  "": "All",
  requested: "Requested",
  confirmed: "Confirmed",
  completed: "Completed",
  no_show: "No-show",
  cancelled: "Cancelled",
} as const

function when(value: string | null): string {
  if (value === null) {
    return "No time"
  }
  return new Intl.DateTimeFormat("en-GB", {
    dateStyle: "medium",
    timeStyle: "short",
    timeZone: "Asia/Dhaka",
  }).format(new Date(value))
}

function StatusFilter({
  id,
  value,
  options,
  onChange,
}: {
  readonly id: string
  readonly value: string
  readonly options: Readonly<Record<string, string>>
  readonly onChange: (value: string) => void
}) {
  return (
    <div className="space-y-1">
      <label htmlFor={id} className="text-sm font-medium">
        Status
      </label>
      <NativeSelect
        id={id}
        value={value}
        onChange={(event) => onChange(event.target.value)}
      >
        {Object.entries(options).map(([code, label]) => (
          <option key={code} value={code}>
            {label}
          </option>
        ))}
      </NativeSelect>
    </div>
  )
}

function AppointmentRows({ status }: { readonly status: string }) {
  return (
    <DirectoryPanel<PlatformAppointment>
      directory={useAppointmentOversight(status || undefined)}
      renderRow={(row) => (
        <li
          key={row.id}
          className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm"
        >
          <div>
            <p className="font-semibold">{when(row.startsAt)}</p>
            <p className="text-muted-foreground">
              {row.workspaceName} · {row.professionalName}
              {row.cancelReasonCode ? ` · ${row.cancelReasonCode}` : ""}
            </p>
          </div>
          <Badge variant="secondary">
            {appointmentStatuses[
              row.status as keyof typeof appointmentStatuses
            ] ?? row.status}
          </Badge>
        </li>
      )}
    />
  )
}

function BookingRows({ status }: { readonly status: string }) {
  return (
    <DirectoryPanel<PlatformBooking>
      directory={useBookingOversight(status || undefined)}
      renderRow={(row) => (
        <li
          key={row.id}
          className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm"
        >
          <div>
            <p className="font-semibold">{row.workspaceName}</p>
            <p className="text-muted-foreground">
              Booked {when(row.createdAt)}
              {row.appointmentId ? " · linked to an appointment" : ""}
            </p>
          </div>
          <Badge variant="secondary">
            {bookingStatuses[row.status as keyof typeof bookingStatuses] ??
              row.status}
          </Badge>
        </li>
      )}
    />
  )
}

/**
 * Appointments and bookings across every workspace, for staff who look for stuck
 * or disputed items. It shows status and timing only, and changes nothing.
 */
export function OperationsOversight() {
  const [appointmentStatus, setAppointmentStatus] = useState("")
  const [bookingStatus, setBookingStatus] = useState("")

  return (
    <div className="space-y-8">
      <section aria-labelledby="oversight-appointments" className="space-y-3">
        <h2 id="oversight-appointments" className="text-lg font-semibold">
          Appointments
        </h2>
        <StatusFilter
          id="appointment-status"
          value={appointmentStatus}
          options={appointmentStatuses}
          onChange={setAppointmentStatus}
        />
        <AppointmentRows key={appointmentStatus} status={appointmentStatus} />
      </section>
      <section aria-labelledby="oversight-bookings" className="space-y-3">
        <h2 id="oversight-bookings" className="text-lg font-semibold">
          Service bookings
        </h2>
        <StatusFilter
          id="booking-status"
          value={bookingStatus}
          options={bookingStatuses}
          onChange={setBookingStatus}
        />
        <BookingRows key={bookingStatus} status={bookingStatus} />
      </section>
    </div>
  )
}
