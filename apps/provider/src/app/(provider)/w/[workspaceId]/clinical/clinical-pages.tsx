"use client"

import { useState, type ReactNode } from "react"
import Link from "next/link"
import { useParams } from "next/navigation"
import {
  ClinicalIcon,
  type ClinicalIconName,
} from "@/components/clinical/clinical-icons"

function useClinicalPaths() {
  const params = useParams<{ workspaceId: string; encounterId?: string }>()
  const base = `/w/${params.workspaceId}/clinical`

  return {
    base,
    encounter: `${base}/encounters`,
    encounterDetail: `${base}/encounters/${params.encounterId ?? ""}`,
  }
}

function PageHeading({
  eyebrow,
  title,
  description,
  action,
}: {
  eyebrow: string
  title: string
  description: string
  action?: ReactNode
}) {
  return (
    <div className="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <p className="mb-2 text-xs font-bold tracking-[0.18em] text-teal-700 uppercase">
          {eyebrow}
        </p>
        <h1 className="text-3xl font-semibold tracking-tight text-slate-900">
          {title}
        </h1>
        <p className="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
          {description}
        </p>
      </div>
      {action}
    </div>
  )
}

function ClinicalButton({
  children,
  onClick,
  variant = "primary",
}: {
  children: ReactNode
  onClick?: () => void
  variant?: "primary" | "secondary"
}) {
  return (
    <button
      type="button"
      onClick={onClick}
      className={`inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition ${
        variant === "primary"
          ? "bg-teal-700 text-white shadow-sm hover:bg-teal-800"
          : "border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
      }`}
    >
      {children}
    </button>
  )
}

function Surface({
  children,
  className = "",
}: {
  children: ReactNode
  className?: string
}) {
  return (
    <section
      className={`rounded-2xl border border-slate-200/80 bg-white shadow-sm ${className}`}
    >
      {children}
    </section>
  )
}

function EmptyState({
  icon,
  title,
  description,
}: {
  icon: ClinicalIconName
  title: string
  description: string
}) {
  return (
    <div className="flex flex-col items-center justify-center px-6 py-14 text-center">
      <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
        <ClinicalIcon name={icon} size={25} />
      </div>
      <h3 className="text-sm font-semibold text-slate-800">{title}</h3>
      <p className="mt-2 max-w-sm text-sm leading-6 text-slate-500">
        {description}
      </p>
    </div>
  )
}

function StatCard({
  label,
  value,
  detail,
  icon,
  tone = "teal",
}: {
  label: string
  value: string
  detail: string
  icon: ClinicalIconName
  tone?: "teal" | "blue" | "rose" | "violet"
}) {
  const tones = {
    teal: "bg-teal-50 text-teal-700",
    blue: "bg-blue-50 text-blue-700",
    rose: "bg-rose-50 text-rose-700",
    violet: "bg-violet-50 text-violet-700",
  }

  return (
    <Surface className="p-5">
      <div className="flex items-start justify-between">
        <div>
          <p className="text-sm text-slate-500">{label}</p>
          <p className="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            {value}
          </p>
          <p className="mt-1 text-xs text-slate-400">{detail}</p>
        </div>
        <div className={`rounded-xl p-3 ${tones[tone]}`}>
          <ClinicalIcon name={icon} size={21} />
        </div>
      </div>
    </Surface>
  )
}

/* ALLERGIES — safety-first workspace */

export function ClinicalAllergiesPage() {
  const [filter, setFilter] = useState("all")

  return (
    <div className="space-y-6">
      <div className="overflow-hidden rounded-3xl bg-gradient-to-br from-rose-950 via-rose-900 to-orange-900 p-6 text-white sm:p-8">
        <div className="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
          <div className="max-w-xl">
            <div className="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-rose-100">
              <ClinicalIcon name="shield" size={15} />
              Patient safety registry
            </div>
            <h1 className="text-3xl font-semibold tracking-tight sm:text-4xl">
              Allergy management
            </h1>
            <p className="mt-3 text-sm leading-6 text-rose-100/75">
              Review and maintain allergy information, reaction history and
              clinical safety considerations.
            </p>
          </div>
          <div className="flex h-28 w-28 items-center justify-center self-start rounded-full border border-white/15 bg-white/10 lg:self-center">
            <ClinicalIcon name="allergy" size={54} className="text-rose-100" />
          </div>
        </div>
        <div className="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3">
          {[
            ["Recorded allergies", "—"],
            ["High-risk alerts", "—"],
            ["Needs review", "—"],
          ].map(([label, value]) => (
            <div
              key={label}
              className="rounded-2xl border border-white/10 bg-white/10 p-4"
            >
              <p className="text-xs text-rose-100/70">{label}</p>
              <p className="mt-2 text-2xl font-semibold">{value}</p>
            </div>
          ))}
        </div>
      </div>

      <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
          <h2 className="text-lg font-semibold text-slate-900">
            Allergy records
          </h2>
          <p className="mt-1 text-sm text-slate-500">
            Browse documented allergy information.
          </p>
        </div>
        <ClinicalButton
          onClick={() =>
            window.alert("Connect the allergy API to add a clinical record.")
          }
        >
          <ClinicalIcon name="plus" size={17} /> Add allergy
        </ClinicalButton>
      </div>

      <Surface className="overflow-hidden">
        <div className="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between">
          <div className="relative w-full sm:max-w-xs">
            <ClinicalIcon
              name="search"
              size={17}
              className="absolute top-3 left-3 text-slate-400"
            />
            <input
              placeholder="Search allergy records..."
              className="w-full rounded-xl border border-slate-200 py-2.5 pr-3 pl-9 text-sm outline-none focus:border-teal-500"
            />
          </div>
          <select
            value={filter}
            onChange={(event) => setFilter(event.target.value)}
            className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none"
          >
            <option value="all">All severities</option>
            <option value="high">High risk</option>
            <option value="moderate">Moderate</option>
            <option value="low">Low risk</option>
          </select>
        </div>
        <EmptyState
          icon="shield"
          title={
            filter === "all"
              ? "No allergy records available"
              : `No ${filter}-risk allergy records`
          }
          description="Patient allergy records will appear here when they are available from the clinical record system."
        />
      </Surface>

      <div className="grid gap-4 md:grid-cols-2">
        <Surface className="p-5">
          <div className="flex items-center gap-3">
            <div className="rounded-xl bg-rose-50 p-2.5 text-rose-700">
              <ClinicalIcon name="alert" />
            </div>
            <div>
              <h3 className="font-semibold text-slate-900">Safety review</h3>
              <p className="text-xs text-slate-500">
                Clinical verification workflow
              </p>
            </div>
          </div>
          <p className="mt-4 text-sm leading-6 text-slate-500">
            Confirm the substance, reaction, severity and verification status
            before relying on an allergy entry for clinical decisions.
          </p>
        </Surface>
        <Surface className="p-5">
          <div className="flex items-center gap-3">
            <div className="rounded-xl bg-orange-50 p-2.5 text-orange-700">
              <ClinicalIcon name="clipboard" />
            </div>
            <div>
              <h3 className="font-semibold text-slate-900">
                Documentation guide
              </h3>
              <p className="text-xs text-slate-500">
                Consistent allergy records
              </p>
            </div>
          </div>
          <p className="mt-4 text-sm leading-6 text-slate-500">
            Record the suspected allergen, observed reaction, onset and source
            of information using your approved clinical workflow.
          </p>
        </Surface>
      </div>
    </div>
  )
}

/* DIAGNOSES — coding and condition workspace */

export function ClinicalDiagnosesPage() {
  const [status, setStatus] = useState("all")

  return (
    <div className="space-y-6">
      <PageHeading
        eyebrow="Clinical records / conditions"
        title="Diagnoses"
        description="A structured workspace for reviewing documented conditions, diagnosis codes and clinical status."
        action={
          <ClinicalButton
            onClick={() =>
              window.alert("Connect the diagnosis API to create a diagnosis.")
            }
          >
            <ClinicalIcon name="plus" size={17} /> Add diagnosis
          </ClinicalButton>
        }
      />

      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Total diagnoses"
          value="—"
          detail="Across accessible records"
          icon="diagnosis"
        />
        <StatCard
          label="Active conditions"
          value="—"
          detail="Currently marked active"
          icon="activity"
          tone="blue"
        />
        <StatCard
          label="Under review"
          value="—"
          detail="Require clinical review"
          icon="clock"
          tone="violet"
        />
      </div>

      <Surface className="overflow-hidden">
        <div className="border-b border-slate-100 p-5">
          <div className="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
              <h2 className="font-semibold text-slate-900">
                Diagnosis register
              </h2>
              <p className="mt-1 text-xs text-slate-500">
                Condition records and coding information
              </p>
            </div>
            <div className="flex flex-col gap-2 sm:flex-row">
              <div className="relative">
                <ClinicalIcon
                  name="search"
                  size={16}
                  className="absolute top-3 left-3 text-slate-400"
                />
                <input
                  placeholder="Find a diagnosis..."
                  className="w-full rounded-xl border border-slate-200 py-2.5 pr-3 pl-9 text-sm outline-none sm:w-56"
                />
              </div>
              <select
                value={status}
                onChange={(event) => setStatus(event.target.value)}
                className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600"
              >
                <option value="all">All statuses</option>
                <option value="active">Active</option>
                <option value="resolved">Resolved</option>
                <option value="review">Under review</option>
              </select>
            </div>
          </div>
        </div>
        <div className="grid grid-cols-[1.5fr_1fr_1fr_1fr] gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
          <span>Condition</span>
          <span>Code system</span>
          <span>Clinical status</span>
          <span>Recorded</span>
        </div>
        <EmptyState
          icon="diagnosis"
          title={
            status === "all"
              ? "No diagnosis records yet"
              : `No ${status} diagnoses`
          }
          description="Diagnoses will be listed here when linked clinical records are available."
        />
      </Surface>

      <Surface className="p-5">
        <div className="flex items-center gap-3">
          <div className="rounded-xl bg-blue-50 p-3 text-blue-700">
            <ClinicalIcon name="clipboard" size={22} />
          </div>
          <div>
            <h3 className="font-semibold text-slate-900">
              Clinical coding workspace
            </h3>
            <p className="text-sm text-slate-500">
              Keep diagnosis descriptions and code systems consistent.
            </p>
          </div>
        </div>
        <div className="mt-5 grid gap-3 sm:grid-cols-3">
          {["ICD-10", "SNOMED CT", "Local terminology"].map((item) => (
            <div
              key={item}
              className="rounded-xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700"
            >
              {item}
              <p className="mt-1 text-xs font-normal text-slate-400">
                Code system reference
              </p>
            </div>
          ))}
        </div>
      </Surface>
    </div>
  )
}

/* ENCOUNTERS — visit history */

export function ClinicalEncountersPage() {
  const paths = useClinicalPaths()
  const [view, setView] = useState("all")

  return (
    <div className="space-y-6">
      <PageHeading
        eyebrow="Care delivery / visit history"
        title="Clinical encounters"
        description="Review consultations, care episodes and encounter documentation in one organized timeline."
        action={
          <ClinicalButton
            onClick={() =>
              window.alert(
                "Connect the encounter API to start a clinical encounter."
              )
            }
          >
            <ClinicalIcon name="plus" size={17} /> New encounter
          </ClinicalButton>
        }
      />

      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          label="Total encounters"
          value="—"
          detail="Available visit records"
          icon="encounter"
        />
        <StatCard
          label="Completed"
          value="—"
          detail="Closed encounters"
          icon="check"
          tone="blue"
        />
        <StatCard
          label="In progress"
          value="—"
          detail="Active care episodes"
          icon="activity"
          tone="violet"
        />
        <StatCard
          label="Scheduled"
          value="—"
          detail="Upcoming clinical visits"
          icon="calendar"
          tone="rose"
        />
      </div>

      <Surface className="overflow-hidden">
        <div className="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
          <div>
            <h2 className="font-semibold text-slate-900">Encounter history</h2>
            <p className="mt-1 text-xs text-slate-500">
              Clinical visits and consultation records
            </p>
          </div>
          <div className="flex flex-wrap gap-2">
            {(
              [
                ["all", "All visits"],
                ["completed", "Completed"],
                ["active", "In progress"],
              ] as const
            ).map(([key, label]) => (
              <button
                key={key}
                type="button"
                onClick={() => setView(key)}
                className={`rounded-lg px-3 py-2 text-xs font-semibold ${
                  view === key
                    ? "bg-teal-700 text-white"
                    : "bg-slate-100 text-slate-600 hover:bg-slate-200"
                }`}
              >
                {label}
              </button>
            ))}
          </div>
        </div>

        <div className="grid grid-cols-[1.3fr_1fr_1fr_1fr_auto] gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
          <span>Encounter</span>
          <span>Patient</span>
          <span>Visit date</span>
          <span>Status</span>
          <span />
        </div>
        <EmptyState
          icon="calendar"
          title={`No ${view === "all" ? "" : view + " "}encounters found`}
          description="Encounter history will appear here when visit records are available."
        />
      </Surface>

      <div className="flex items-center justify-between rounded-2xl border border-teal-100 bg-teal-50/70 p-5">
        <div className="flex items-center gap-3">
          <div className="rounded-xl bg-white p-2.5 text-teal-700 shadow-sm">
            <ClinicalIcon name="calendar" />
          </div>
          <div>
            <p className="font-semibold text-slate-800">
              Encounter documentation
            </p>
            <p className="mt-1 text-xs text-slate-500">
              Open a visit to review its clinical details.
            </p>
          </div>
        </div>
        <Link
          href={paths.encounter}
          className="text-sm font-semibold text-teal-800"
        >
          View history →
        </Link>
      </div>
    </div>
  )
}

/* ENCOUNTER DETAILS — focused consultation workspace */

export function ClinicalEncounterDetailPage() {
  const paths = useClinicalPaths()
  const [tab, setTab] = useState("overview")

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center gap-2 text-sm text-slate-400">
        <Link href={paths.encounter} className="hover:text-teal-700">
          Encounters
        </Link>
        <ClinicalIcon name="chevron" size={14} />
        <span className="font-medium text-slate-700">Encounter details</span>
      </div>

      <div className="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div className="bg-gradient-to-r from-slate-950 via-slate-900 to-teal-950 p-6 text-white sm:p-8">
          <div className="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
            <div>
              <p className="text-xs font-bold tracking-[0.18em] text-teal-300 uppercase">
                Clinical encounter
              </p>
              <h1 className="mt-2 text-3xl font-semibold">
                Encounter overview
              </h1>
              <p className="mt-2 text-sm text-slate-300">
                Review consultation information and associated clinical
                documentation.
              </p>
            </div>
            <span className="inline-flex w-fit items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-slate-200">
              <span className="h-2 w-2 rounded-full bg-slate-400" />
              Record status unavailable
            </span>
          </div>
          <div className="mt-8 grid gap-4 border-t border-white/10 pt-5 sm:grid-cols-3">
            <div>
              <p className="text-xs text-slate-400">Encounter reference</p>
              <p className="mt-1 font-medium">Not loaded</p>
            </div>
            <div>
              <p className="text-xs text-slate-400">Patient</p>
              <p className="mt-1 font-medium">Not linked</p>
            </div>
            <div>
              <p className="text-xs text-slate-400">Visit date</p>
              <p className="mt-1 font-medium">Not available</p>
            </div>
          </div>
        </div>

        <div className="flex gap-1 overflow-x-auto border-b border-slate-100 px-4 pt-3">
          {(
            [
              ["overview", "Overview"],
              ["notes", "Clinical notes"],
              ["diagnoses", "Diagnoses"],
              ["observations", "Observations"],
            ] as const
          ).map(([key, label]) => (
            <button
              key={key}
              type="button"
              onClick={() => setTab(key)}
              className={`border-b-2 px-4 py-3 text-sm font-semibold whitespace-nowrap ${
                tab === key
                  ? "border-teal-700 text-teal-800"
                  : "border-transparent text-slate-500 hover:text-slate-800"
              }`}
            >
              {label}
            </button>
          ))}
        </div>

        <div className="p-5 sm:p-7">
          {tab === "overview" && (
            <div className="grid gap-4 md:grid-cols-2">
              {[
                [
                  "Visit summary",
                  "clipboard",
                  "Review the purpose and summary of this encounter.",
                ],
                [
                  "Care team",
                  "user",
                  "View clinicians and care team members associated with this visit.",
                ],
                [
                  "Encounter timing",
                  "clock",
                  "Review start time, end time and visit duration.",
                ],
                [
                  "Clinical status",
                  "activity",
                  "Review the current state of the encounter.",
                ],
              ].map(([title, icon, description]) => (
                <div
                  key={title}
                  className="rounded-2xl border border-slate-200 p-5"
                >
                  <div className="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                    <ClinicalIcon name={icon as ClinicalIconName} />
                  </div>
                  <h3 className="font-semibold text-slate-800">{title}</h3>
                  <p className="mt-1 text-sm leading-6 text-slate-500">
                    {description}
                  </p>
                </div>
              ))}
            </div>
          )}
          {tab === "notes" && (
            <EmptyState
              icon="note"
              title="No encounter notes loaded"
              description="Notes linked to this encounter will appear here."
            />
          )}
          {tab === "diagnoses" && (
            <EmptyState
              icon="diagnosis"
              title="No diagnoses linked"
              description="Encounter diagnoses will appear here when available."
            />
          )}
          {tab === "observations" && (
            <EmptyState
              icon="vitals"
              title="No observations loaded"
              description="Vitals and other observations linked to this encounter will appear here."
            />
          )}
        </div>
      </div>
    </div>
  )
}

/* NOTES — clinical document editor */

export function ClinicalNotesPage() {
  const [noteType, setNoteType] = useState("consultation")
  const [content, setContent] = useState("")
  const [title, setTitle] = useState("")

  return (
    <div className="space-y-6">
      <PageHeading
        eyebrow="Clinical documentation"
        title="Clinical notes"
        description="Prepare structured consultation notes and organize clinical documentation."
        action={
          <ClinicalButton
            variant="secondary"
            onClick={() => {
              setTitle("")
              setContent("")
            }}
          >
            <ClinicalIcon name="plus" size={17} /> Clear editor
          </ClinicalButton>
        }
      />

      <div className="grid gap-5 xl:grid-cols-[minmax(0,1fr)_300px]">
        <Surface className="overflow-hidden">
          <div className="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div className="flex items-center gap-3">
              <div className="rounded-xl bg-violet-50 p-2.5 text-violet-700">
                <ClinicalIcon name="note" size={21} />
              </div>
              <div>
                <h2 className="font-semibold text-slate-900">Note composer</h2>
                <p className="text-xs text-slate-500">
                  Structured clinical documentation
                </p>
              </div>
            </div>
            <span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
              Draft workspace
            </span>
          </div>

          <div className="space-y-5 p-5 sm:p-7">
            <div className="grid gap-4 sm:grid-cols-2">
              <label className="block">
                <span className="mb-2 block text-xs font-semibold text-slate-600">
                  Note title
                </span>
                <input
                  value={title}
                  onChange={(event) => setTitle(event.target.value)}
                  placeholder="Enter note title"
                  className="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-500"
                />
              </label>
              <label className="block">
                <span className="mb-2 block text-xs font-semibold text-slate-600">
                  Document type
                </span>
                <select
                  value={noteType}
                  onChange={(event) => setNoteType(event.target.value)}
                  className="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-teal-500"
                >
                  <option value="consultation">Consultation note</option>
                  <option value="progress">Progress note</option>
                  <option value="soap">SOAP note</option>
                  <option value="discharge">Discharge summary</option>
                  <option value="referral">Referral note</option>
                </select>
              </label>
            </div>

            <div className="rounded-2xl border border-slate-200">
              <div className="flex flex-wrap items-center gap-2 border-b border-slate-100 bg-slate-50/70 px-4 py-3">
                {["B", "I", "U"].map((item) => (
                  <button
                    key={item}
                    type="button"
                    className="h-8 w-8 rounded-lg border border-slate-200 bg-white text-sm font-bold text-slate-600"
                  >
                    {item}
                  </button>
                ))}
                <div className="mx-1 h-5 w-px bg-slate-200" />
                <span className="text-xs text-slate-400">
                  Clinical note body
                </span>
              </div>
              <textarea
                value={content}
                onChange={(event) => setContent(event.target.value)}
                rows={14}
                placeholder={
                  noteType === "soap"
                    ? "Subjective:\n\nObjective:\n\nAssessment:\n\nPlan:"
                    : "Write your clinical note here..."
                }
                className="w-full resize-y rounded-b-2xl p-5 text-sm leading-7 text-slate-700 outline-none placeholder:text-slate-300"
              />
            </div>

            <div className="flex flex-wrap items-center justify-between gap-3">
              <p className="text-xs text-slate-400">
                {content.length} characters
              </p>
              <div className="flex gap-2">
                <ClinicalButton
                  variant="secondary"
                  onClick={() =>
                    window.alert("Draft preview: " + (title || "Untitled note"))
                  }
                >
                  Preview
                </ClinicalButton>
                <ClinicalButton
                  onClick={() =>
                    window.alert(
                      "Connect the clinical notes API to save this note."
                    )
                  }
                >
                  <ClinicalIcon name="save" size={16} /> Save note
                </ClinicalButton>
              </div>
            </div>
          </div>
        </Surface>

        <div className="space-y-4">
          <Surface className="p-5">
            <h3 className="font-semibold text-slate-900">
              Documentation guide
            </h3>
            <p className="mt-2 text-sm leading-6 text-slate-500">
              Use a consistent structure to make notes clear and useful for the
              care team.
            </p>
            <div className="mt-5 space-y-3">
              {[
                ["Subjective", "Patient-reported symptoms and history"],
                ["Objective", "Observed findings and measurements"],
                ["Assessment", "Clinical impression"],
                ["Plan", "Next steps and follow-up"],
              ].map(([name, detail], index) => (
                <div key={name} className="flex gap-3">
                  <span className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-violet-50 text-xs font-bold text-violet-700">
                    {index + 1}
                  </span>
                  <div>
                    <p className="text-sm font-semibold text-slate-700">
                      {name}
                    </p>
                    <p className="text-xs leading-5 text-slate-400">{detail}</p>
                  </div>
                </div>
              ))}
            </div>
          </Surface>

          <Surface className="bg-slate-950 p-5 text-white">
            <ClinicalIcon name="shield" size={25} className="text-teal-300" />
            <h3 className="mt-4 font-semibold">Clinical integrity</h3>
            <p className="mt-2 text-sm leading-6 text-slate-300">
              Ensure notes are accurate, attributable and reviewed according to
              your organization's documentation policy.
            </p>
          </Surface>
        </div>
      </div>
    </div>
  )
}

/* OBSERVATIONS — vitals and measurement dashboard */

export function ClinicalObservationsPage() {
  const [period, setPeriod] = useState("all")

  const measurements: {
    name: string
    unit: string
    icon: ClinicalIconName
    tone: string
  }[] = [
    { name: "Blood pressure", unit: "mmHg", icon: "pressure", tone: "rose" },
    { name: "Heart rate", unit: "bpm", icon: "heart", tone: "pink" },
    {
      name: "Body temperature",
      unit: "°C",
      icon: "thermometer",
      tone: "orange",
    },
    { name: "Oxygen saturation", unit: "%", icon: "activity", tone: "blue" },
    {
      name: "Respiratory rate",
      unit: "breaths/min",
      icon: "vitals",
      tone: "teal",
    },
    { name: "Body weight", unit: "kg", icon: "user", tone: "violet" },
  ]

  const toneClasses: Record<string, string> = {
    rose: "bg-rose-50 text-rose-700",
    pink: "bg-pink-50 text-pink-700",
    orange: "bg-orange-50 text-orange-700",
    blue: "bg-blue-50 text-blue-700",
    teal: "bg-teal-50 text-teal-700",
    violet: "bg-violet-50 text-violet-700",
  }

  return (
    <div className="space-y-6">
      <PageHeading
        eyebrow="Clinical measurements / patient monitoring"
        title="Observations & vitals"
        description="Review physiological measurements and observation records with a clear clinical overview."
        action={
          <ClinicalButton
            onClick={() =>
              window.alert(
                "Connect the observations API to record a measurement."
              )
            }
          >
            <ClinicalIcon name="plus" size={17} /> Record observation
          </ClinicalButton>
        }
      />

      <div className="overflow-hidden rounded-3xl border border-slate-200 bg-white">
        <div className="grid gap-0 lg:grid-cols-[1fr_280px]">
          <div className="p-6 sm:p-8">
            <div className="flex items-center gap-3">
              <div className="rounded-2xl bg-teal-50 p-3 text-teal-700">
                <ClinicalIcon name="activity" size={25} />
              </div>
              <div>
                <h2 className="text-lg font-semibold text-slate-900">
                  Observation overview
                </h2>
                <p className="text-xs text-slate-500">
                  Latest available measurement summary
                </p>
              </div>
            </div>
            <div className="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3">
              {[
                ["Measurements", "—"],
                ["Latest recorded", "—"],
                ["Trend available", "—"],
              ].map(([label, value]) => (
                <div key={label} className="rounded-2xl bg-slate-50 p-4">
                  <p className="text-xs text-slate-500">{label}</p>
                  <p className="mt-2 text-xl font-semibold text-slate-800">
                    {value}
                  </p>
                </div>
              ))}
            </div>
          </div>
          <div className="flex flex-col justify-center bg-gradient-to-br from-teal-800 to-cyan-950 p-6 text-white">
            <ClinicalIcon name="heart" size={34} className="text-teal-200" />
            <p className="mt-4 text-sm font-medium text-teal-100">
              Patient monitoring
            </p>
            <p className="mt-2 text-2xl font-semibold">Vital signs</p>
            <p className="mt-2 text-xs leading-5 text-teal-100/70">
              A consolidated view of recorded physiological observations.
            </p>
          </div>
        </div>
      </div>

      <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
          <h2 className="text-lg font-semibold text-slate-900">
            Measurement categories
          </h2>
          <p className="mt-1 text-sm text-slate-500">
            Explore each observation type.
          </p>
        </div>
        <select
          value={period}
          onChange={(event) => setPeriod(event.target.value)}
          className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600"
        >
          <option value="all">All time</option>
          <option value="week">Last 7 days</option>
          <option value="month">Last 30 days</option>
          <option value="year">Last 12 months</option>
        </select>
      </div>

      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        {measurements.map((item) => (
          <Surface
            key={item.name}
            className="p-5 transition hover:-translate-y-0.5 hover:shadow-md"
          >
            <div className="flex items-start justify-between">
              <div className={`rounded-xl p-3 ${toneClasses[item.tone]}`}>
                <ClinicalIcon name={item.icon} size={22} />
              </div>
              <button
                type="button"
                aria-label={`More about ${item.name}`}
                className="rounded-lg p-2 text-slate-400 hover:bg-slate-100"
              >
                <ClinicalIcon name="more" />
              </button>
            </div>
            <h3 className="mt-5 font-semibold text-slate-800">{item.name}</h3>
            <p className="mt-1 text-xs text-slate-400">Unit: {item.unit}</p>
            <div className="mt-5 flex items-end justify-between border-t border-slate-100 pt-4">
              <div>
                <p className="text-xs text-slate-400">Latest value</p>
                <p className="mt-1 text-2xl font-semibold text-slate-400">—</p>
              </div>
              <span className="text-xs font-medium text-slate-400">
                No data
              </span>
            </div>
          </Surface>
        ))}
      </div>

      <Surface className="overflow-hidden">
        <div className="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
          <div>
            <h2 className="font-semibold text-slate-900">
              Observation history
            </h2>
            <p className="mt-1 text-xs text-slate-500">
              Recorded values and measurement dates
            </p>
          </div>
          <ClinicalButton
            variant="secondary"
            onClick={() =>
              window.alert(
                "Connect the observations API to export measurement history."
              )
            }
          >
            <ClinicalIcon name="download" size={16} /> Export
          </ClinicalButton>
        </div>
        <div className="grid grid-cols-[1.3fr_1fr_1fr_1fr] gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
          <span>Observation</span>
          <span>Value</span>
          <span>Recorded at</span>
          <span>Source</span>
        </div>
        <EmptyState
          icon="vitals"
          title={`No observations in ${period === "all" ? "the record" : period === "week" ? "the last 7 days" : period === "month" ? "the last 30 days" : "the last 12 months"}`}
          description="Recorded vital signs and measurements will appear here."
        />
      </Surface>
    </div>
  )
}
