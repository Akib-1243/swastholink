"use client"

import { NativeSelect } from "@swastholink/ui/components/native-select"
import Link from "next/link"
import { useParams } from "next/navigation"
import { useState } from "react"
import {
  List,
  Panel,
  PatientLink,
  Save,
  input,
  link,
  moment,
  useScope,
} from "./care"

type Booking = {
  id: string
  version: number
  patientId: string
  serviceOfferingId: string | null
  appointmentId: string | null
  status: string
  patientNote: string | null
  createdAt: string | null
}

const bookingLabels: Record<string, string> = {
  pending: "Awaiting confirmation",
  requested: "Requested by patient",
  confirmed: "Confirmed",
  completed: "Completed",
  cancelled: "Cancelled",
  no_show: "No-show",
}

/**
 * The service and package bookings this workspace serves. Laravel checks that the
 * viewer works here; only the patient can cancel a booking.
 */
export function Bookings() {
  const { workspaceId, base } = useScope()
  const { bookingId } = useParams<{ bookingId?: string }>()
  const [status, setStatus] = useState("")

  return (
    <Panel title={bookingId ? "Booking details" : "Bookings"}>
      {!bookingId && (
        <label>
          Booking status
          <NativeSelect
            className={input}
            value={status}
            onChange={(event) => setStatus(event.target.value)}
          >
            <option value="">All bookings</option>
            <option value="requested">Requested by patient</option>
            <option value="confirmed">Confirmed</option>
            <option value="completed">Completed</option>
            <option value="no_show">No-show</option>
            <option value="cancelled">Cancelled</option>
          </NativeSelect>
        </label>
      )}
      <List<Booking>
        key={status}
        path={
          bookingId
            ? "healthcare-access/bookings/" + encodeURIComponent(bookingId)
            : "healthcare-access/bookings"
        }
        detail={!!bookingId}
        query={{
          workspaceId,
          status: bookingId ? undefined : status || undefined,
        }}
        empty="No bookings yet."
      >
        {(b, refresh) => {
          const path = "healthcare-access/bookings/" + b.id
          const body = { version: b.version }
          const open = b.status === "requested" || b.status === "pending"
          return (
            <>
              <Link className={link} href={base + "/bookings/" + b.id}>
                {bookingLabels[b.status] ?? b.status}
                {b.createdAt ? ` · booked ${moment(b.createdAt)}` : ""}
              </Link>
              <p>
                <PatientLink id={b.patientId} />
              </p>
              {bookingId && b.patientNote ? <p>Note: {b.patientNote}</p> : null}
              {bookingId && b.appointmentId ? (
                <Link
                  className={link + " block"}
                  href={base + "/appointments/" + b.appointmentId}
                >
                  Open the linked appointment
                </Link>
              ) : null}
              <div className="flex flex-wrap gap-3">
                {open && (
                  <Save
                    label="Confirm booking"
                    path={path + "/confirm"}
                    body={body}
                    refresh={refresh}
                  />
                )}
                {b.status === "confirmed" && (
                  <>
                    <Save
                      label="Mark completed"
                      path={path + "/complete"}
                      body={body}
                      refresh={refresh}
                    />
                    <Save
                      label="Mark no-show"
                      path={path + "/no-show"}
                      body={body}
                      refresh={refresh}
                      confirm="Mark this patient as not having come?"
                    />
                  </>
                )}
              </div>
            </>
          )
        }}
      </List>
    </Panel>
  )
}
