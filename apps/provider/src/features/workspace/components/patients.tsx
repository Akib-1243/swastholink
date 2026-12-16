"use client"
import { Input } from "@swastholink/ui/components/input"
import { Button } from "@swastholink/ui/components/button"

import { useState } from "react"
import Link from "next/link"
import {
  Field,
  List,
  Panel,
  Read,
  Save,
  button,
  card,
  input,
  link,
  moment,
  useScope,
  type Patient,
} from "./care"
import { Records, type RecordInfo } from "./records"

export function Directory({ search = false }: { search?: boolean }) {
  const { base, workspaceId } = useScope()
  const [name, setName] = useState("")
  return (
    <Panel title={search ? "Search patients" : "Patient directory"}>
      <form
        className="flex gap-2"
        onSubmit={(event) => {
          event.preventDefault()
          setName(String(new FormData(event.currentTarget).get("name")).trim())
        }}
      >
        <Input
          className={input}
          name="name"
          aria-label="Patient name"
          placeholder="Search by patient name"
          maxLength={100}
        />
        <Button type="submit" className={button}>
          Search
        </Button>
      </form>
      <List<Patient>
        key={name}
        path="patients"
        query={{ workspaceId, search: name || undefined }}
      >
        {(p) => (
          <>
            <Link
              className={link}
              href={base + "/patients/" + p.id + "/profile"}
            >
              {p.displayName}
            </Link>
            <p>
              {p.access} · {p.id}
            </p>
          </>
        )}
      </List>
    </Panel>
  )
}
type Connection = {
  id: string
  status: string
  requestedBy: string
  requestedAt: string
  patient: { id: string; displayName?: string }
}
export function Connections({
  mode,
}: {
  mode: "registration" | "requests" | "connect" | "access"
}) {
  const { workspaceId, patientId } = useScope()
  const requests = mode === "requests"
  const title = {
    requests: "Patient requests",
    access: "Patient access",
    registration: "Patient registration",
    connect: "Connect patients",
  }[mode]
  return (
    <Panel title={title}>
      {mode === "registration" && (
        <p>
          Patients register their own account and patient profile. Once
          registered, ask for the patient ID and send a connection request.
          Sharing clinical records requires separate consent.
        </p>
      )}
      <List<Connection>
        path="patient-connections"
        query={{
          workspaceId,
          patientId,
          status: requests ? "requested" : undefined,
        }}
        tools={
          requests || patientId
            ? undefined
            : (refresh) => (
                <div className={card}>
                  <Save
                    label="Request connection"
                    path="patient-connections"
                    body={{ workspaceId }}
                    refresh={refresh}
                  >
                    <Field name="patientId" label="Patient ID" />
                  </Save>
                </div>
              )
        }
      >
        {(c, refresh) => (
          <>
            <p className="font-semibold">
              {c.patient.displayName || c.patient.id} · {c.status}
            </p>
            <p>
              Requested by {c.requestedBy} · {moment(c.requestedAt)}
            </p>
            <div className="flex gap-2">
              {(c.status === "requested" && c.requestedBy === "patient"
                ? ["accept", "reject"]
                : c.status === "accepted"
                  ? ["disconnect"]
                  : []
              ).map((action) => (
                <Save
                  key={action}
                  label={action.charAt(0).toUpperCase() + action.slice(1)}
                  path={"patient-connections/" + c.id + "/" + action}
                  refresh={refresh}
                  confirm={
                    action === "accept" ? undefined : "Confirm " + action + "?"
                  }
                />
              ))}
            </div>
          </>
        )}
      </List>
    </Panel>
  )
}
export function Profile() {
  const { workspaceId, patientId } = useScope()
  return (
    <Read<Patient>
      path={"patients/" + encodeURIComponent(patientId ?? "")}
      query={{ workspaceId }}
    >
      {(patient) => (
        <div className={card}>
          <h2 className="text-lg font-bold">{patient.displayName}</h2>
          <p>Access · {patient.access}</p>
          {patient.birthDate && <p>Born {patient.birthDate}</p>}
          {patient.administrativeGender && (
            <p>Administrative gender · {patient.administrativeGender}</p>
          )}
        </div>
      )}
    </Read>
  )
}
export function Timeline() {
  const { workspaceId, patientId } = useScope()
  return (
    <Panel title="Patient timeline">
      <List<RecordInfo & { id: string }>
        path="patient-records"
        query={{ workspaceId, patientId }}
      >
        {(r) => (
          <>
            <h2 className="font-semibold">
              {r.recordKind.replaceAll("_", " ")} · {r.status}
            </h2>
            <p>
              {moment(r.eventAt)} · {r.author?.name}
            </p>
          </>
        )}
      </List>
    </Panel>
  )
}
export function Health() {
  const [section, setSection] = useState<
    "allergies" | "diagnoses" | "observations" | "clinical-notes"
  >("allergies")
  return (
    <>
      <div className="flex flex-wrap gap-4 p-4">
        {(
          ["allergies", "diagnoses", "observations", "clinical-notes"] as const
        ).map((k) => (
          <Button
            type="button"
            variant="link"
            className={link}
            key={k}
            onClick={() => setSection(k)}
          >
            {k.replace("-", " ")}
          </Button>
        ))}
      </div>
      <Records key={section} kind={section} />
    </>
  )
}
