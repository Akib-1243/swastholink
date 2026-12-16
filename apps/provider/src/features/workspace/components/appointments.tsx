"use client"
import { Input } from "@swastholink/ui/components/input"
import { NativeSelect } from "@swastholink/ui/components/native-select"
import { Button } from "@swastholink/ui/components/button"

import Link from "next/link"
import { useParams } from "next/navigation"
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
export function Appointments({
  view,
  date,
}: {
  date?: string
  view: "calendar" | "requests" | "upcoming" | "detail"
}) {
  const { workspaceId, base } = useScope()
  const { appointmentId } = useParams<{ appointmentId?: string }>()
  const day = date
  const [openedAt] = useState(() => Date.now())
  const [status, setStatus] = useState("")

  const title = {
    calendar: "Visits",
    requests: "Appointment requests",
    upcoming: "Upcoming appointments",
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
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            {view === "calendar" && (
              <option value="cancelled">Cancelled</option>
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
          status: view === "requests" ? "pending" : status || undefined,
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
          return (
            <>
              <Link className={link} href={base + "/" + path}>
                {moment(a.startsAt)} · {a.status}
              </Link>
              <p>
                <PatientLink id={a.patientId} />
              </p>
              {a.status !== "cancelled" &&
                Date.parse(a.startsAt) > openedAt && (
                  <>
                    <div className="flex flex-wrap gap-3">
                      {a.status === "pending" && (
                        <Save
                          label="Confirm appointment"
                          path={path + "/confirm"}
                          body={body}
                          refresh={refresh}
                        />
                      )}
                      <Save
                        label="Cancel appointment"
                        path={path + "/cancel"}
                        body={body}
                        refresh={refresh}
                        confirm="Cancel this appointment?"
                      />
                    </div>
                    <Expand label="Change time">
                      <Save
                        label="Reschedule"
                        path={path + "/reschedule"}
                        body={body}
                        refresh={refresh}
                      >
                        <Slots />
                      </Save>
                    </Expand>
                  </>
                )}
            </>
          )
        }}
      </List>
    </Panel>
  )
}
