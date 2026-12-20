"use client"
import { Input } from "@swastholink/ui/components/input"
import { NativeSelect } from "@swastholink/ui/components/native-select"
import { Button } from "@swastholink/ui/components/button"

import Link from "next/link"
import { useParams } from "next/navigation"
// This router starts the top loading bar on push and replace.
import { useRouter } from "nextjs-toploader/app"
import { useState } from "react"
import {
  List,
  Panel,
  PatientLink,
  PatientPicker,
  Read,
  Save,
  card,
  input,
  link,
  moment,
  useScope,
  type Page,
} from "./care"
import { Expand } from "./records"

type Slot = {
  id: string
  startsAt: string
  available: boolean
  booked: boolean
  version: number
}
type Visit = {
  id: string
  patientId: string
  startsAt: string
  version: number
  status: string
  slotId?: string
  professionalId?: string
  serialNumber?: number
  reason?: string
}
type OpenSlot = { id: string; startsAt: string; available: number }

const statusLabels: Record<string, string> = {
  pending: "Awaiting confirmation",
  requested: "Requested by patient",
  confirmed: "Confirmed",
  checked_in: "Checked in",
  completed: "Completed",
  cancelled: "Cancelled",
  no_show: "No-show",
  declined: "Declined",
}

function dhakaDay(value: string | number) {
  return new Date(value).toLocaleDateString("en-CA", { timeZone: "Asia/Dhaka" })
}
export function Availability() {
  const { workspaceId } = useScope()
  return (
    <Panel title="Appointment availability">
      <List<Slot>
        path="schedules"
        query={{ workspaceId }}
        tools={(refresh) => (
          <div className={card}>
            <p>
              Each visit lasts 30 minutes. Choose an hour or half hour in Dhaka
              time.
            </p>
            <Save
              label="Add available time"
              path="schedules"
              body={{ workspaceId }}
              refresh={refresh}
              transform={({ start }) => ({
                startsAt: new Date(start + "+06:00").toISOString(),
              })}
            >
              <label>
                Start time
                <Input
                  className={input}
                  name="start"
                  type="datetime-local"
                  step={1800}
                  required
                />
              </label>
            </Save>
          </div>
        )}
      >
        {(s, refresh) => (
          <>
            <h2 className="font-semibold">
              {moment(s.startsAt)} ·{" "}
              {s.booked ? "Booked" : s.available ? "Available" : "Unavailable"}
            </h2>
            {!s.booked && (
              <Save
                path={"schedules/" + s.id}
                patch
                body={{
                  workspaceId,
                  available: !s.available,
                  version: s.version,
                }}
                label={s.available ? "Close slot" : "Reopen slot"}
                refresh={refresh}
              />
            )}
          </>
        )}
      </List>
    </Panel>
  )
}
function Slots({ day }: { day?: string }) {
  const { workspaceId, base } = useScope()
  const [page, setPage] = useState(1)
  return (
    <Read<Page<Slot>>
      path="schedules"
      query={{ workspaceId, day, available: 1, page, perPage: 50 }}
    >
      {({ data, meta }) => (
        <div>
          <label>
            Available time
            <NativeSelect
              name="scheduleId"
              className={input}
              required
              defaultValue=""
            >
              <option value="">Select…</option>
              {data.map((s) => (
                <option key={s.id} value={s.id}>
                  {moment(s.startsAt)}
                </option>
              ))}
            </NativeSelect>
          </label>
          {page > 1 && (
            <Button
              variant="link"
              type="button"
              className={link}
              onClick={() => setPage(page - 1)}
            >
              Earlier times
            </Button>
          )}
          {page * 50 < meta.total && (
            <Button
              variant="link"
              type="button"
              className={link}
              onClick={() => setPage(page + 1)}
            >
              Later times
            </Button>
          )}
          <Link
            className={link + " block"}
            href={base + "/appointments/availability"}
          >
            Manage availability
          </Link>
        </div>
      )}
    </Read>
  )
}
/** Another open time of the same professional, for an appointment booked on a slot. */
function SlotChoices({
  professionalId,
  startsAt,
}: {
  professionalId: string
  startsAt: string
}) {
  const [day, setDay] = useState(() => dhakaDay(startsAt))
  return (
    <div>
      <label>
        Day
        <Input
          className={input}
          type="date"
          value={day}
          onChange={(event) => setDay(event.target.value)}
        />
      </label>
      <Read<Page<OpenSlot>>
        path="discovery/slots"
        query={{ professionalId, date: day, perPage: 50 }}
      >
        {({ data }) => {
          const open = data.filter(
            (slot) => slot.available > 0 && slot.startsAt !== startsAt
          )
          return open.length === 0 ? (
            <p>No other open times on this day.</p>
          ) : (
            <label>
              New time
              <NativeSelect
                name="slotId"
                className={input}
                required
                defaultValue=""
              >
                <option value="">Select…</option>
                {open.map((slot) => (
                  <option key={slot.id} value={slot.id}>
                    {moment(slot.startsAt)}
                  </option>
                ))}
              </NativeSelect>
            </label>
          )
        }}
      </Read>
    </div>
  )
}

export function Appointments({
  view,
  date,
}: {
  date?: string
  view: "calendar" | "requests" | "upcoming" | "completed" | "detail"
}) {
  const { workspaceId, base } = useScope()
  const { appointmentId } = useParams<{ appointmentId?: string }>()
  const router = useRouter()
  const day = date
  const [openedAt] = useState(() => Date.now())
  const [status, setStatus] = useState("")

  const title = {
    calendar: "Visits",
    requests: "Appointment requests",
    upcoming: "Upcoming appointments",
    completed: "Completed appointments",
    detail: "Appointment details",
  }[view]
  return (
    <Panel title={title}>
      {(view === "calendar" || view === "upcoming") && (
        <label>
          Visit status
          <NativeSelect
            className={input}
            value={status}
            onChange={(event) => setStatus(event.target.value)}
          >
            <option value="">All visits</option>
            <option value="pending,requested">Awaiting confirmation</option>
            <option value="confirmed">Confirmed</option>
            <option value="checked_in">Checked in</option>
            {view === "calendar" && (
              <>
                <option value="completed">Completed</option>
                <option value="no_show">No-show</option>
                <option value="cancelled">Cancelled</option>
                <option value="declined">Declined</option>
              </>
            )}
          </NativeSelect>
        </label>
      )}
      <List<Visit>
        key={String(day) + status}
        path={
          appointmentId
            ? "appointments/" + encodeURIComponent(appointmentId)
            : "appointments"
        }
        detail={!!appointmentId}
        query={{
          workspaceId,
          day: day || undefined,
          // Slot bookings that need approval arrive as `requested`; clinic-made ones as `pending`.
          status:
            view === "requests"
              ? "pending,requested"
              : view === "completed"
                ? "completed,no_show"
                : status || undefined,
          upcoming: view === "upcoming" || view === "requests" ? 1 : undefined,
        }}
        tools={
          appointmentId
            ? undefined
            : (refresh) => (
                <Expand label="Book appointment">
                  <Save
                    path="appointments"
                    label="Request appointment"
                    body={{ workspaceId }}
                    refresh={refresh}
                  >
                    <PatientPicker />
                    <Slots day={day} />
                  </Save>
                </Expand>
              )
        }
      >
        {(a, refresh) => {
          const path = "appointments/" + a.id
          const body = { workspaceId, version: a.version }
          const starts = Date.parse(a.startsAt)
          const ahead = starts > openedAt
          const request = a.status === "pending" || a.status === "requested"
          const today = dhakaDay(starts) === dhakaDay(openedAt)
          return (
            <>
              <Link className={link} href={base + "/" + path}>
                {moment(a.startsAt)} · {statusLabels[a.status] ?? a.status}
                {a.serialNumber ? ` · Serial ${a.serialNumber}` : ""}
              </Link>
              <p>
                <PatientLink id={a.patientId} />
              </p>
              {appointmentId && a.reason ? <p>Reason: {a.reason}</p> : null}
              <div className="flex flex-wrap gap-3">
                {request && ahead && (
                  <>
                    <Save
                      label="Confirm appointment"
                      path={path + "/confirm"}
                      body={body}
                      refresh={refresh}
                    />
                    <Save
                      label="Decline request"
                      path={path + "/decline"}
                      body={body}
                      refresh={refresh}
                      confirm="Decline this request? The patient is told and the time is freed."
                    />
                  </>
                )}
                {a.status === "confirmed" && today && (
                  <Save
                    label="Check in"
                    path={path + "/check-in"}
                    body={body}
                    refresh={refresh}
                  />
                )}
                {(a.status === "confirmed" || a.status === "checked_in") &&
                  !ahead && (
                    <Save
                      label="Mark completed"
                      path={path + "/complete"}
                      body={body}
                      refresh={refresh}
                    />
                  )}
                {a.status === "confirmed" && !ahead && (
                  <Save
                    label="Mark no-show"
                    path={path + "/no-show"}
                    body={body}
                    refresh={refresh}
                    confirm="Mark this patient as not having come?"
                  />
                )}
                {(a.status === "confirmed" || a.status === "checked_in") &&
                  !ahead && (
                    <Save
                      label="Start visit"
                      path="encounters"
                      body={{
                        appointmentId: a.id,
                        eventAt: new Date().toISOString(),
                        encounterType: "outpatient",
                      }}
                      refresh={refresh}
                      onSuccess={(data) => {
                        if (
                          typeof data === "object" &&
                          data !== null &&
                          "id" in data &&
                          typeof data.id === "string"
                        ) {
                          router.push(
                            base +
                              "/clinical/encounters/" +
                              encodeURIComponent(data.id)
                          )
                        }
                      }}
                    />
                  )}
                {(request || a.status === "confirmed") && ahead && (
                  <Save
                    label="Cancel appointment"
                    path={path + "/cancel"}
                    body={body}
                    refresh={refresh}
                    confirm="Cancel this appointment? The patient is told."
                  />
                )}
              </div>
              {(request || a.status === "confirmed") && ahead && (
                <Expand label="Change time">
                  <Save
                    label="Reschedule"
                    path={path + "/reschedule"}
                    body={body}
                    refresh={refresh}
                  >
                    {a.slotId && a.professionalId ? (
                      <SlotChoices
                        professionalId={a.professionalId}
                        startsAt={a.startsAt}
                      />
                    ) : (
                      <Slots />
                    )}
                  </Save>
                </Expand>
              )}
            </>
          )
        }}
      </List>
    </Panel>
  )
}
