"use client"
import {
  Directory,
  Profile,
  Connections,
  Timeline,
  Health,
} from "@/features/workspace/patients"
import { Records, Orders } from "@/features/workspace/records"
import { type ReactNode } from "react"
import Link from "next/link"
import { useParams } from "next/navigation"
import { PatientIcon } from "@/components/patients/patient-icons"

function usePatientPaths() {
  const params = useParams<{ workspaceId: string; patientId?: string }>()
  const base = `/w/${encodeURIComponent(params.workspaceId)}/patients`
  const patient = params.patientId ?? ""
  return { base, patient, detail: `${base}/${encodeURIComponent(patient)}` }
}

function Panel({
  children,
  className = "",
}: {
  children: ReactNode
  className?: string
}) {
  return (
    <section
      className={`rounded-2xl border border-slate-200 bg-white shadow-sm ${className}`}
    >
      {children}
    </section>
  )
}

function PatientDetailHeader({ active }: { active: string }) {
  const { base, patient, detail } = usePatientPaths()
  const tabs = [
    ["profile", "Overview"],
    ["timeline", "Timeline"],
    ["encounters", "Encounters"],
    ["health-profile", "Health profile"],
    ["prescriptions", "Prescriptions"],
    ["diagnostics", "Diagnostics"],
    ["access", "Access"],
  ]

  return (
    <Panel className="overflow-hidden">
      <div className="bg-gradient-to-r from-teal-950 to-teal-800 p-5 text-white sm:p-7">
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center">
          <div className="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/15 bg-white/10 text-teal-100">
            <PatientIcon name="user" size={31} />
          </div>
          <div className="min-w-0 flex-1">
            <p className="text-xs font-bold tracking-widest text-teal-200 uppercase">
              Patient record
            </p>
            <h2 className="mt-1 text-xl font-bold">Patient profile</h2>
            <p className="mt-1 truncate text-sm text-teal-100/70">
              Record ID: {patient || "Not selected"}
            </p>
          </div>
          <Link
            href={`${base}/directory`}
            className="rounded-xl border border-white/20 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10"
          >
            Back to directory
          </Link>
        </div>
      </div>
      <nav className="flex gap-1 overflow-x-auto p-3">
        {tabs.map(([key, label]) => (
          <Link
            key={key}
            href={`${detail}/${key}`}
            aria-current={active === key ? "page" : undefined}
            className={`shrink-0 rounded-xl px-3 py-2.5 text-xs font-bold transition ${active === key ? "bg-teal-700 text-white" : "text-slate-500 hover:bg-slate-100 hover:text-slate-900"}`}
          >
            {label}
          </Link>
        ))}
      </nav>
    </Panel>
  )
}

export function PatientDirectoryPage() {
  return <Directory />
}

export function PatientSearchPage() {
  return <Directory search />
}

export function PatientRegistrationPage() {
  return <Connections mode="registration" />
}

export function PatientRequestsPage() {
  return <Connections mode="requests" />
}

export function PatientConnectPage() {
  return <Connections mode="connect" />
}

export function PatientProfilePage() {
  return (
    <div className="space-y-4">
      <PatientDetailHeader active="profile" />
      <Profile />
    </div>
  )
}

export function PatientTimelinePage() {
  return (
    <div className="space-y-4">
      <PatientDetailHeader active="timeline" />
      <Timeline />
    </div>
  )
}

export function PatientEncountersPage() {
  return (
    <div className="space-y-4">
      <PatientDetailHeader active="encounters" />
      <Records kind="encounters" />
    </div>
  )
}

export function PatientHealthProfilePage() {
  return (
    <div className="space-y-4">
      <PatientDetailHeader active="health-profile" />
      <Health />
    </div>
  )
}

export function PatientPrescriptionsPage() {
  return (
    <div className="space-y-4">
      <PatientDetailHeader active="prescriptions" />
      <Records kind="prescriptions" />
    </div>
  )
}

export function PatientDiagnosticsPage() {
  return (
    <div className="space-y-4">
      <PatientDetailHeader active="diagnostics" />
      <Orders />
      <Records kind="diagnostic-results" />
    </div>
  )
}

export function PatientAccessPage() {
  return (
    <div className="space-y-4">
      <PatientDetailHeader active="access" />
      <Profile />
      <Connections mode="access" />
    </div>
  )
}
