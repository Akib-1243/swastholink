"use client"

import { useState, type ReactNode } from "react"
import Link from "next/link"
import { useParams } from "next/navigation"
import { PatientIcon } from "@/components/patients/patient-icons"

function usePatientPaths() {
  const params = useParams<{ workspaceId: string; patientId?: string }>()
  const base = `/w/${encodeURIComponent(params.workspaceId)}/patients`
  const patient = params.patientId ?? ""
  return { base, patient, detail: `${base}/${encodeURIComponent(patient)}` }
}

function Heading({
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
    <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <p className="mb-2 text-xs font-bold tracking-[0.16em] text-teal-700 uppercase">
          {eyebrow}
        </p>
        <h1 className="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">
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

function ActionLink({ href, children }: { href: string; children: ReactNode }) {
  return (
    <Link
      href={href}
      className="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800"
    >
      {children}
    </Link>
  )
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

function Field({
  label,
  placeholder,
  type = "text",
  value,
  onChange,
}: {
  label: string
  placeholder?: string
  type?: string
  value?: string
  onChange?: (value: string) => void
}) {
  return (
    <label className="block">
      <span className="mb-2 block text-sm font-semibold text-slate-700">
        {label}
      </span>
      <input
        type={type}
        value={value}
        onChange={(event) => onChange?.(event.target.value)}
        placeholder={placeholder}
        className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 transition outline-none placeholder:text-slate-400 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-50"
      />
    </label>
  )
}

function EmptyPanel({
  icon,
  title,
  description,
}: {
  icon:
    | "users"
    | "file"
    | "calendar"
    | "heart"
    | "shield"
    | "flask"
    | "pill"
    | "activity"
    | "link"
    | "search"
    | "lock"
    | "clock"
  title: string
  description: string
}) {
  return (
    <div className="flex flex-col items-center px-6 py-14 text-center">
      <div className="flex h-16 w-16 items-center justify-center rounded-[22px] bg-teal-50 text-teal-700 ring-8 ring-teal-50/50">
        <PatientIcon name={icon} size={28} />
      </div>
      <h3 className="mt-6 text-lg font-bold text-slate-900">{title}</h3>
      <p className="mt-2 max-w-md text-sm leading-6 text-slate-500">
        {description}
      </p>
    </div>
  )
}

/* 01 — DIRECTORY */


/* 01 — DIRECTORY */

export function PatientDirectoryPage() {
  const { base } = usePatientPaths()
  const [query, setQuery] = useState("")
  const [status, setStatus] = useState("All patients")
  const [showFilters, setShowFilters] = useState(false)

  return (
    <div className="space-y-7">
      <section className="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#063e43] via-[#075e60] to-[#087f78] p-7 text-white shadow-xl sm:p-10">
        <svg
          className="pointer-events-none absolute -right-8 -top-10 h-80 w-80 opacity-20"
          viewBox="0 0 320 320"
          fill="none"
          aria-hidden="true"
        >
          <circle cx="160" cy="160" r="125" stroke="white" strokeWidth="1.5" />
          <circle cx="160" cy="160" r="94" stroke="white" strokeWidth="1.5" strokeDasharray="5 8" />
          <circle cx="160" cy="160" r="62" stroke="white" strokeWidth="1.5" />
          <path d="M160 35V285M35 160H285" stroke="white" strokeWidth="1" />
          <circle cx="160" cy="160" r="12" fill="white" />
          <circle cx="160" cy="35" r="7" fill="#8CE7D5" />
          <circle cx="285" cy="160" r="7" fill="#8CE7D5" />
        </svg>

        <div className="relative z-10 grid items-center gap-8 lg:grid-cols-[1fr_260px]">
          <div>
            <div className="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-teal-100">
              <PatientIcon name="users" size={15} />
              PATIENT MANAGEMENT
            </div>

            <h1 className="max-w-xl text-3xl font-bold tracking-tight sm:text-4xl">
              Patient directory
            </h1>

            <p className="mt-3 max-w-lg text-sm leading-7 text-teal-100/80">
              A central place to organize patient records, access clinical
              information and coordinate care.
            </p>

            <div className="mt-7 flex flex-wrap gap-3">
              <ActionLink href={`${base}/registration`}>
                <PatientIcon name="plus" size={17} />
                Register patient
              </ActionLink>

              <a
                href={`${base}/search`}
                className="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
              >
                <PatientIcon name="search" size={17} />
                Find patient
              </a>
            </div>
          </div>

          <div className="hidden justify-center lg:flex">
            <svg
              viewBox="0 0 240 220"
              className="w-full max-w-[230px]"
              fill="none"
              aria-label="Patient care illustration"
              role="img"
            >
              <rect x="25" y="20" width="190" height="170" rx="28" fill="#FFFFFF" fillOpacity=".10" stroke="#FFFFFF" strokeOpacity=".3" />
              <rect x="48" y="45" width="144" height="115" rx="18" fill="#FFFFFF" />
              <circle cx="120" cy="86" r="23" fill="#B7EEE3" />
              <path d="M81 145C84 120 99 108 120 108C141 108 156 120 159 145" fill="#0B827A" />
              <path d="M120 75V97M109 86H131" stroke="#087F78" strokeWidth="4" strokeLinecap="round" />
              <rect x="88" y="171" width="64" height="7" rx="3.5" fill="#B7EEE3" />
              <circle cx="33" cy="50" r="10" fill="#8CE7D5" />
              <circle cx="207" cy="150" r="12" fill="#8CE7D5" />
              <path d="M25 91H44M35 81V101" stroke="#FFFFFF" strokeWidth="2" strokeLinecap="round" />
              <path d="M196 35L205 44L222 25" stroke="#8CE7D5" strokeWidth="4" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
          </div>
        </div>
      </section>

      <div className="grid gap-4 sm:grid-cols-3">
        {[
          {
            label: "Total patients",
            value: "0",
            note: "Registered records",
            icon: "users" as const,
            color: "bg-teal-50 text-teal-700",
          },
          {
            label: "Recently added",
            value: "0",
            note: "New registrations",
            icon: "clock" as const,
            color: "bg-blue-50 text-blue-700",
          },
          {
            label: "Active records",
            value: "0",
            note: "Available records",
            icon: "activity" as const,
            color: "bg-violet-50 text-violet-700",
          },
        ].map((item) => (
          <Panel key={item.label} className="p-5 transition hover:-translate-y-0.5 hover:shadow-md">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-sm font-medium text-slate-500">
                  {item.label}
                </p>
                <p className="mt-3 text-3xl font-bold tracking-tight text-slate-950">
                  {item.value}
                </p>
                <p className="mt-1 text-xs text-slate-400">{item.note}</p>
              </div>
              <div className={`rounded-2xl p-3.5 ${item.color}`}>
                <PatientIcon name={item.icon} size={24} />
              </div>
            </div>
          </Panel>
        ))}
      </div>

      <Panel className="overflow-hidden">
        <div className="flex flex-col gap-4 border-b border-slate-100 p-5 lg:flex-row lg:items-center">
          <div className="relative min-w-0 flex-1">
            <PatientIcon
              name="search"
              className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"
              size={18}
            />
            <input
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder="Search by patient name, ID, email or phone..."
              className="w-full rounded-xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-4 text-sm outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-50"
            />
          </div>

          <select
            value={status}
            onChange={(e) => setStatus(e.target.value)}
            className="rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm font-semibold text-slate-600 outline-none focus:border-teal-500"
          >
            <option>All patients</option>
            <option>Active</option>
            <option>Inactive</option>
          </select>

          <button
            type="button"
            onClick={() => setShowFilters(!showFilters)}
            className={`inline-flex items-center justify-center gap-2 rounded-xl border px-4 py-3.5 text-sm font-semibold transition ${
              showFilters
                ? "border-teal-300 bg-teal-50 text-teal-800"
                : "border-slate-200 text-slate-600 hover:bg-slate-50"
            }`}
          >
            <PatientIcon name="filter" size={17} />
            Filters
          </button>
        </div>

        {showFilters && (
          <div className="grid gap-4 border-b border-slate-100 bg-slate-50/70 p-5 sm:grid-cols-2">
            <div>
              <p className="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">
                Record status
              </p>
              <p className="text-sm text-slate-600">
                Current selection: {status}
              </p>
            </div>
            <button
              type="button"
              onClick={() => {
                setStatus("All patients")
                setQuery("")
              }}
              className="text-left text-sm font-semibold text-teal-700 hover:text-teal-900 sm:text-right"
            >
              Clear filters
            </button>
          </div>
        )}

        <div className="hidden grid-cols-5 gap-3 border-b border-slate-100 bg-slate-50/80 px-5 py-4 text-[11px] font-bold uppercase tracking-wider text-slate-400 md:grid">
          <span className="col-span-2">Patient information</span>
          <span>Patient ID</span>
          <span>Last visit</span>
          <span>Record status</span>
        </div>

        <div className="px-5 py-12 sm:py-16">
          <div className="mx-auto max-w-md text-center">
            <svg
              viewBox="0 0 180 145"
              className="mx-auto mb-5 h-36 w-44"
              fill="none"
              role="img"
              aria-label="Empty patient directory"
            >
              <rect x="27" y="13" width="126" height="116" rx="18" fill="#F0FDFA" />
              <rect x="48" y="31" width="84" height="86" rx="12" fill="white" stroke="#CCFBF1" strokeWidth="2" />
              <circle cx="90" cy="59" r="15" fill="#99F6E4" />
              <path d="M65 101C67 82 76 75 90 75C104 75 113 82 115 101" fill="#0F766E" />
              <path d="M90 50V68M81 59H99" stroke="#0F766E" strokeWidth="3" strokeLinecap="round" />
              <circle cx="35" cy="36" r="7" fill="#5EEAD4" />
              <circle cx="148" cy="99" r="8" fill="#99F6E4" />
              <path d="M22 92L28 98L40 84" stroke="#0F766E" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
            </svg>

            <h3 className="text-lg font-bold text-slate-900">
              {query
                ? "No matching patient records"
                : "Your directory is ready"}
            </h3>

            <p className="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
              {query
                ? "Try another search term or clear your filters."
                : "Patient records will appear here when they are available in your workspace."}
            </p>

            {!query && (
              <Link
                href={`${base}/registration`}
                className="mt-5 inline-flex items-center gap-2 rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-800"
              >
                <PatientIcon name="plus" size={16} />
                Register first patient
              </Link>
            )}
          </div>
        </div>

        <div className="border-t border-slate-100 px-5 py-4 text-xs font-medium text-slate-400">
          No patient records loaded
        </div>
      </Panel>
    </div>
  )
}


/* 02 — SEARCH */


export function PatientSearchPage() {
  const [query, setQuery] = useState("")
  const [category, setCategory] = useState("All identifiers")
  const [searched, setSearched] = useState(false)

  const identifiers = [
    { name: "Patient name", detail: "First or last name", icon: "user" as const },
    { name: "Patient ID", detail: "Unique record identifier", icon: "file" as const },
    { name: "Email address", detail: "Registered email", icon: "mail" as const },
    { name: "Phone number", detail: "Contact number", icon: "phone" as const },
  ]

  return (
    <div className="space-y-7">
      {/* Search workspace header */}
      <section className="overflow-hidden rounded-3xl border border-slate-200 bg-white">
        <div className="grid lg:grid-cols-[1fr_300px]">
          <div className="p-6 sm:p-9">
            <div className="mb-5 inline-flex items-center gap-2 rounded-full bg-teal-50 px-3 py-1.5 text-xs font-bold tracking-wider text-teal-800">
              <PatientIcon name="search" size={15} />
              PATIENT DISCOVERY
            </div>

            <h1 className="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">
              Find the right patient.
            </h1>

            <p className="mt-3 max-w-xl text-sm leading-7 text-slate-500">
              Search using a known identifier to locate an existing patient
              record in your workspace.
            </p>

            <form
              className="mt-8 space-y-3"
              onSubmit={(e) => {
                e.preventDefault()
                setSearched(true)
              }}
            >
              <label className="text-xs font-bold uppercase tracking-wider text-slate-500">
                Search identifier
              </label>

              <div className="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-slate-50 p-2 focus-within:border-teal-500 focus-within:ring-4 focus-within:ring-teal-50 sm:flex-row">
                <div className="flex min-w-0 flex-1 items-center gap-3 px-3">
                  <PatientIcon name="search" size={20} className="shrink-0 text-teal-700" />
                  <input
                    value={query}
                    onChange={(e) => {
                      setQuery(e.target.value)
                      setSearched(false)
                    }}
                    placeholder="Enter patient name, ID, email or phone..."
                    className="min-w-0 flex-1 bg-transparent py-3 text-sm text-slate-900 outline-none placeholder:text-slate-400"
                  />
                </div>

                <button
                  type="submit"
                  disabled={!query.trim()}
                  className="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-teal-800 disabled:cursor-not-allowed disabled:opacity-40"
                >
                  <PatientIcon name="search" size={17} />
                  Search records
                </button>
              </div>
            </form>

            <div className="mt-5 flex flex-wrap items-center gap-2 text-xs text-slate-400">
              <PatientIcon name="shield" size={14} />
              Search is limited to records available to your workspace.
            </div>
          </div>

          {/* Custom search illustration */}
          <div className="relative hidden min-h-[290px] items-center justify-center overflow-hidden bg-gradient-to-br from-[#e6faf5] via-[#d5f4ee] to-[#c3ebe4] p-7 lg:flex">
            <div className="absolute -right-16 -top-16 h-56 w-56 rounded-full border border-teal-700/10" />
            <div className="absolute -bottom-20 -left-16 h-64 w-64 rounded-full border border-teal-700/10" />

            <svg viewBox="0 0 280 240" className="relative z-10 w-full max-w-[260px]" fill="none" role="img" aria-label="Patient search illustration">
              <rect x="35" y="28" width="174" height="180" rx="20" fill="white" stroke="#99D9CC" strokeWidth="2" />
              <rect x="53" y="48" width="138" height="14" rx="7" fill="#DDF5EF" />
              <circle cx="91" cy="108" r="24" fill="#B8E9DD" />
              <path d="M55 171C58 143 72 132 91 132C110 132 124 143 127 171" fill="#0F766E" />
              <rect x="143" y="91" width="43" height="8" rx="4" fill="#B6E6DB" />
              <rect x="143" y="108" width="32" height="7" rx="3.5" fill="#D6EEE8" />
              <rect x="143" y="125" width="40" height="7" rx="3.5" fill="#D6EEE8" />
              <circle cx="192" cy="158" r="34" fill="#0F766E" fillOpacity=".13" />
              <circle cx="192" cy="158" r="22" stroke="#0F766E" strokeWidth="6" />
              <path d="M208 175L229 196" stroke="#0F766E" strokeWidth="8" strokeLinecap="round" />
              <circle cx="226" cy="54" r="11" fill="#0F766E" />
              <path d="M221 54L225 58L232 49" stroke="white" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" />
              <circle cx="40" cy="191" r="7" fill="#64CDB7" />
            </svg>
          </div>
        </div>
      </section>

      {/* Identifier selection */}
      <section>
        <div className="mb-4 flex flex-wrap items-end justify-between gap-3">
          <div>
            <p className="text-xs font-bold uppercase tracking-widest text-teal-700">
              Search methods
            </p>
            <h2 className="mt-1 text-xl font-bold text-slate-900">
              Choose an identifier
            </h2>
          </div>
          <p className="text-xs text-slate-400">
            Select the type of information you have
          </p>
        </div>

        <div className="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
          {identifiers.map((item) => {
            const selected = category === item.name

            return (
              <button
                key={item.name}
                type="button"
                onClick={() => {
                  setCategory(selected ? "All identifiers" : item.name)
                  setSearched(false)
                }}
                className={`group flex items-center gap-4 rounded-2xl border p-4 text-left transition ${
                  selected
                    ? "border-teal-500 bg-teal-50 ring-2 ring-teal-100"
                    : "border-slate-200 bg-white hover:border-teal-300 hover:bg-teal-50/40"
                }`}
              >
                <span className={`flex h-12 w-12 shrink-0 items-center justify-center rounded-xl transition ${
                  selected
                    ? "bg-teal-700 text-white"
                    : "bg-slate-100 text-slate-600 group-hover:bg-teal-100 group-hover:text-teal-800"
                }`}>
                  <PatientIcon name={item.icon} size={21} />
                </span>
                <span className="min-w-0">
                  <span className="block text-sm font-bold text-slate-800">
                    {item.name}
                  </span>
                  <span className="mt-1 block text-xs text-slate-400">
                    {item.detail}
                  </span>
                </span>
              </button>
            )
          })}
        </div>
      </section>

      {/* Results workspace */}
      <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div className="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <div className="flex items-center gap-2">
              <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                <PatientIcon name="file" size={18} />
              </span>
              <h2 className="font-bold text-slate-900">Search results</h2>
            </div>
            <p className="mt-2 text-xs text-slate-500">
              Patient records matching your search criteria.
            </p>
          </div>

          <select
            value={category}
            onChange={(e) => setCategory(e.target.value)}
            className="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-600 outline-none focus:border-teal-500"
          >
            <option>All identifiers</option>
            <option>Patient name</option>
            <option>Patient ID</option>
            <option>Email address</option>
            <option>Phone number</option>
          </select>
        </div>

        <div className="p-6 sm:p-10">
          <div className="mx-auto max-w-lg text-center">
            <div className="relative mx-auto mb-6 flex h-32 w-32 items-center justify-center rounded-full bg-gradient-to-br from-teal-50 to-cyan-100">
              <div className="absolute inset-3 rounded-full border border-dashed border-teal-300" />
              <PatientIcon name="search" size={43} className="text-teal-700" />
              <span className="absolute bottom-2 right-1 flex h-9 w-9 items-center justify-center rounded-full border-4 border-white bg-teal-600 text-white">
                <PatientIcon name="user" size={15} />
              </span>
            </div>

            <h3 className="text-lg font-bold text-slate-900">
              {searched
                ? "No matching records available"
                : "Ready to find a patient?"}
            </h3>

            <p className="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
              {searched
                ? "No patient records are currently available to match this search. Check the identifier and try again when records are connected."
                : "Enter an identifier above and start your search. Matching patient records will be displayed in this workspace when available."}
            </p>

            {searched && (
              <button
                type="button"
                onClick={() => {
                  setQuery("")
                  setSearched(false)
                  setCategory("All identifiers")
                }}
                className="mt-5 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
              >
                Clear search
              </button>
            )}
          </div>
        </div>
      </section>
    </div>
  )
}


/* 03 — REGISTRATION */

export function PatientRegistrationPage() {
  const { base } = usePatientPaths()
  const [step, setStep] = useState(1)
  const [values, setValues] = useState({
    firstName: "",
    lastName: "",
    dob: "",
    gender: "",
    phone: "",
    email: "",
    address: "",
    emergency: "",
    blood: "",
    allergies: "",
  })
  const set = (key: keyof typeof values, value: string) =>
    setValues((old) => ({ ...old, [key]: value }))

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient management / New record"
        title="Patient registration"
        description="Capture identity, contact and essential health information."
      />
      <div className="grid gap-6 lg:grid-cols-[minmax(0,1fr)_280px]">
        <div className="space-y-5">
          <Panel className="p-5 sm:p-7">
            <div className="mb-7 flex items-center justify-between">
              <div>
                <p className="text-sm font-bold text-slate-900">
                  New patient record
                </p>
                <p className="mt-1 text-xs text-slate-500">
                  Registration details
                </p>
              </div>
              <span className="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-bold text-teal-700">
                Step {step} of 3
              </span>
            </div>
            <div className="mb-8 flex gap-2">
              {[1, 2, 3].map((n) => (
                <div
                  key={n}
                  className={`h-1.5 flex-1 rounded-full ${step >= n ? "bg-teal-600" : "bg-slate-100"}`}
                />
              ))}
            </div>
            {step === 1 && (
              <>
                <h3 className="mb-1 text-lg font-bold text-slate-900">
                  Personal information
                </h3>
                <p className="mb-6 text-sm text-slate-500">
                  Enter the patient's legal and demographic details.
                </p>
                <div className="grid gap-5 sm:grid-cols-2">
                  <Field
                    label="First name"
                    placeholder="First name"
                    value={values.firstName}
                    onChange={(v) => set("firstName", v)}
                  />
                  <Field
                    label="Last name"
                    placeholder="Last name"
                    value={values.lastName}
                    onChange={(v) => set("lastName", v)}
                  />
                  <Field
                    label="Date of birth"
                    type="date"
                    value={values.dob}
                    onChange={(v) => set("dob", v)}
                  />
                  <label>
                    <span className="mb-2 block text-sm font-semibold text-slate-700">
                      Gender
                    </span>
                    <select
                      value={values.gender}
                      onChange={(e) => set("gender", e.target.value)}
                      className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                    >
                      <option value="">Select</option>
                      <option>Female</option>
                      <option>Male</option>
                      <option>Other</option>
                      <option>Prefer not to say</option>
                    </select>
                  </label>
                </div>
              </>
            )}
            {step === 2 && (
              <>
                <h3 className="mb-1 text-lg font-bold text-slate-900">
                  Contact information
                </h3>
                <p className="mb-6 text-sm text-slate-500">
                  Add the patient's communication details.
                </p>
                <div className="grid gap-5 sm:grid-cols-2">
                  <Field
                    label="Phone number"
                    placeholder="+880..."
                    value={values.phone}
                    onChange={(v) => set("phone", v)}
                  />
                  <Field
                    label="Email address"
                    type="email"
                    placeholder="name@example.com"
                    value={values.email}
                    onChange={(v) => set("email", v)}
                  />
                  <div className="sm:col-span-2">
                    <Field
                      label="Address"
                      placeholder="Street, city, postal code"
                      value={values.address}
                      onChange={(v) => set("address", v)}
                    />
                  </div>
                  <div className="sm:col-span-2">
                    <Field
                      label="Emergency contact"
                      placeholder="Contact name and phone"
                      value={values.emergency}
                      onChange={(v) => set("emergency", v)}
                    />
                  </div>
                </div>
              </>
            )}
            {step === 3 && (
              <>
                <h3 className="mb-1 text-lg font-bold text-slate-900">
                  Health information
                </h3>
                <p className="mb-6 text-sm text-slate-500">
                  Optional health information supplied during registration.
                </p>
                <div className="grid gap-5 sm:grid-cols-2">
                  <label>
                    <span className="mb-2 block text-sm font-semibold text-slate-700">
                      Blood group
                    </span>
                    <select
                      value={values.blood}
                      onChange={(e) => set("blood", e.target.value)}
                      className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                    >
                      <option value="">Not provided</option>
                      {["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"].map(
                        (v) => (
                          <option key={v}>{v}</option>
                        )
                      )}
                    </select>
                  </label>
                  <Field
                    label="Known allergies"
                    placeholder="If provided"
                    value={values.allergies}
                    onChange={(v) => set("allergies", v)}
                  />
                </div>
                <div className="mt-6 rounded-xl border border-teal-100 bg-teal-50 p-4 text-sm leading-6 text-teal-900">
                  Review all entered information before submitting it through
                  the connected registration workflow.
                </div>
              </>
            )}
            <div className="mt-8 flex flex-wrap justify-between gap-3 border-t border-slate-100 pt-5">
              <Link
                href={`${base}/directory`}
                className="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50"
              >
                Cancel
              </Link>
              <div className="flex gap-2">
                {step > 1 && (
                  <button
                    type="button"
                    onClick={() => setStep(step - 1)}
                    className="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600"
                  >
                    Back
                  </button>
                )}
                {step < 3 ? (
                  <button
                    type="button"
                    onClick={() => setStep(step + 1)}
                    className="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-800"
                  >
                    Continue <span aria-hidden>→</span>
                  </button>
                ) : (
                  <button
                    type="button"
                    onClick={() =>
                      window.alert(
                        "Registration preview only. No patient record was created."
                      )
                    }
                    className="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-800"
                  >
                    Review details
                  </button>
                )}
              </div>
            </div>
          </Panel>
        </div>
        <aside className="space-y-4">
          <Panel className="overflow-hidden">
            <div className="bg-gradient-to-br from-teal-800 to-teal-950 p-5 text-white">
              <div className="mb-4 inline-flex rounded-xl bg-white/10 p-3">
                <PatientIcon name="shield" size={23} />
              </div>
              <h3 className="font-bold">Patient information</h3>
              <p className="mt-2 text-sm leading-6 text-teal-100/75">
                Handle personal and health information with care and appropriate
                authorization.
              </p>
            </div>
            <div className="space-y-3 p-5 text-sm text-slate-600">
              {[
                "Verify identity details",
                "Confirm contact information",
                "Review health information",
              ].map((x) => (
                <p key={x} className="flex items-center gap-2">
                  <PatientIcon
                    name="check"
                    size={16}
                    className="text-teal-700"
                  />
                  {x}
                </p>
              ))}
            </div>
          </Panel>
        </aside>
      </div>
    </div>
  )
}

/* 04 — REQUESTS */

export function PatientRequestsPage() {
  const [filter, setFilter] = useState("All requests")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient management / Inbox"
        title="Patient requests"
        description="Review incoming requests and manage patient-related workflows."
      />
      <div className="grid gap-4 sm:grid-cols-3">
        {[
          ["All requests", "0"],
          ["Pending review", "0"],
          ["Reviewed", "0"],
        ].map(([label, value], i) => (
          <Panel key={label} className="p-5">
            <p className="text-sm text-slate-500">{label}</p>
            <div className="mt-2 flex items-center justify-between">
              <span className="text-3xl font-bold text-slate-950">{value}</span>
              <span
                className={`rounded-xl p-3 ${i === 1 ? "bg-amber-50 text-amber-700" : "bg-teal-50 text-teal-700"}`}
              >
                <PatientIcon
                  name={i === 0 ? "file" : i === 1 ? "clock" : "check"}
                />
              </span>
            </div>
          </Panel>
        ))}
      </div>
      <Panel>
        <div className="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 className="font-bold text-slate-900">Request inbox</h2>
            <p className="mt-1 text-xs text-slate-500">
              Requests requiring attention.
            </p>
          </div>
          <div className="flex flex-wrap gap-2">
            {["All requests", "Pending", "Approved", "Declined"].map((x) => (
              <button
                key={x}
                onClick={() => setFilter(x)}
                className={`rounded-xl px-3 py-2 text-xs font-semibold ${filter === x ? "bg-teal-700 text-white" : "bg-slate-100 text-slate-600 hover:bg-slate-200"}`}
              >
                {x}
              </button>
            ))}
          </div>
        </div>
        <div className="grid grid-cols-1 divide-y divide-slate-100 lg:grid-cols-[1fr_300px] lg:divide-x lg:divide-y-0">
          <EmptyPanel
            icon="file"
            title="No requests to review"
            description="Incoming patient requests will be listed here with their submitted details and current status."
          />
          <div className="bg-slate-50/70 p-5">
            <p className="text-sm font-bold text-slate-800">Request details</p>
            <div className="mt-5 rounded-xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center">
              <PatientIcon
                name="file"
                size={25}
                className="mx-auto text-slate-300"
              />
              <p className="mt-3 text-sm font-semibold text-slate-600">
                Select a request
              </p>
              <p className="mt-1 text-xs leading-5 text-slate-400">
                Choose an item from the inbox to review its details.
              </p>
            </div>
            <button
              type="button"
              disabled
              className="mt-4 w-full rounded-xl bg-teal-700 py-3 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40"
            >
              Review request
            </button>
          </div>
        </div>
      </Panel>
    </div>
  )
}

/* 05 — CONNECT */

export function PatientConnectPage() {
  const [method, setMethod] = useState("invite")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient management / Network"
        title="Connect with patients"
        description="Start a patient connection workflow using an invitation or an existing patient identifier."
      />
      <div className="grid gap-5 lg:grid-cols-[1.1fr_.9fr]">
        <Panel className="overflow-hidden">
          <div className="bg-gradient-to-br from-teal-800 via-teal-900 to-slate-950 p-7 text-white sm:p-9">
            <div className="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-teal-100">
              <PatientIcon name="link" size={28} />
            </div>
            <h2 className="text-2xl font-bold">
              Build a connected care relationship
            </h2>
            <p className="mt-3 max-w-lg text-sm leading-6 text-teal-100/75">
              Use your workspace's approved patient connection process to
              establish access to the correct record.
            </p>
            <div className="mt-7 flex flex-wrap gap-2 text-xs font-semibold text-teal-50">
              <span className="rounded-full border border-white/15 bg-white/10 px-3 py-2">
                Verified identity
              </span>
              <span className="rounded-full border border-white/15 bg-white/10 px-3 py-2">
                Patient consent
              </span>
              <span className="rounded-full border border-white/15 bg-white/10 px-3 py-2">
                Controlled access
              </span>
            </div>
          </div>
          <div className="p-6">
            <div className="grid grid-cols-2 gap-3">
              {(
                [
                  ["invite", "Send invitation", "mail"],
                  ["existing", "Find existing patient", "search"],
                ] as const
              ).map(([key, label, icon]) => (
                <button
                  key={key}
                  onClick={() => setMethod(key)}
                  className={`rounded-xl border p-4 text-left transition ${method === key ? "border-teal-300 bg-teal-50 ring-2 ring-teal-50" : "border-slate-200 hover:bg-slate-50"}`}
                >
                  <PatientIcon
                    name={icon}
                    className={
                      method === key ? "text-teal-700" : "text-slate-500"
                    }
                  />
                  <p className="mt-3 text-sm font-bold text-slate-800">
                    {label}
                  </p>
                </button>
              ))}
            </div>
            <div className="mt-5 space-y-4">
              {method === "invite" ? (
                <>
                  <Field
                    label="Patient email"
                    placeholder="patient@example.com"
                  />
                  <p className="text-xs leading-5 text-slate-400">
                    An invitation must be sent through an authorized connection
                    service.
                  </p>
                </>
              ) : (
                <>
                  <Field
                    label="Patient ID"
                    placeholder="Enter an existing patient ID"
                  />
                  <p className="text-xs leading-5 text-slate-400">
                    Use an identifier supplied by the patient or an authorized
                    record source.
                  </p>
                </>
              )}
              <button
                type="button"
                onClick={() =>
                  window.alert(
                    "Connection workflow preview. No invitation or connection was created."
                  )
                }
                className="w-full rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-800"
              >
                {method === "invite" ? "Prepare invitation" : "Find patient"}
              </button>
            </div>
          </div>
        </Panel>
        <div className="space-y-5">
          <Panel className="p-6">
            <h3 className="font-bold text-slate-900">Connection principles</h3>
            <div className="mt-5 space-y-5">
              {[
                [
                  "Identity verification",
                  "Confirm that the record belongs to the correct patient.",
                  "user",
                ],
                [
                  "Patient consent",
                  "Respect the patient's consent and sharing preferences.",
                  "heart",
                ],
                [
                  "Permission control",
                  "Grant only the access required for the care relationship.",
                  "shield",
                ],
              ].map(([title, desc, icon]) => (
                <div key={title} className="flex gap-3">
                  <div className="rounded-xl bg-teal-50 p-3 text-teal-700">
                    <PatientIcon name={icon as "user" | "heart" | "shield"} />
                  </div>
                  <div>
                    <p className="text-sm font-bold text-slate-800">{title}</p>
                    <p className="mt-1 text-xs leading-5 text-slate-500">
                      {desc}
                    </p>
                  </div>
                </div>
              ))}
            </div>
          </Panel>
          <Panel className="p-6">
            <p className="text-sm font-bold text-slate-900">
              Connection activity
            </p>
            <div className="mt-4 rounded-xl bg-slate-50 p-5 text-center">
              <p className="text-2xl font-bold text-slate-900">0</p>
              <p className="mt-1 text-xs text-slate-500">
                Active connections loaded
              </p>
            </div>
          </Panel>
        </div>
      </div>
    </div>
  )
}

/* Shared patient detail header */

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

/* 06 — PROFILE */

export function PatientProfilePage() {
  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient record / Overview"
        title="Patient profile"
        description="Identity, contact information and patient record overview."
      />
      <PatientDetailHeader active="profile" />
      <div className="grid gap-5 lg:grid-cols-[1.1fr_.9fr]">
        <Panel className="p-6">
          <div className="flex items-center justify-between">
            <h3 className="font-bold text-slate-900">Personal details</h3>
            <span className="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
              Record details
            </span>
          </div>
          <div className="mt-6 grid gap-5 sm:grid-cols-2">
            {[
              ["Full name", "Not available", "user"],
              ["Date of birth", "Not available", "calendar"],
              ["Gender", "Not available", "user"],
              ["Patient ID", "Not available", "file"],
              ["Email address", "Not available", "mail"],
              ["Phone number", "Not available", "phone"],
            ].map(([label, value, icon]) => (
              <div
                key={label}
                className="flex gap-3 border-b border-slate-100 pb-4"
              >
                <div className="h-fit rounded-lg bg-slate-50 p-2 text-slate-500">
                  <PatientIcon
                    name={
                      icon as "user" | "calendar" | "file" | "mail" | "phone"
                    }
                    size={17}
                  />
                </div>
                <div>
                  <p className="text-xs text-slate-400">{label}</p>
                  <p className="mt-1 text-sm font-semibold text-slate-700">
                    {value}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </Panel>
        <div className="space-y-5">
          <Panel className="p-6">
            <h3 className="font-bold text-slate-900">Care snapshot</h3>
            <div className="mt-5 grid grid-cols-2 gap-3">
              {[
                ["Encounters", "0"],
                ["Prescriptions", "0"],
                ["Diagnostics", "0"],
                ["Timeline events", "0"],
              ].map(([label, value]) => (
                <div key={label} className="rounded-xl bg-slate-50 p-4">
                  <p className="text-2xl font-bold text-slate-900">{value}</p>
                  <p className="mt-1 text-xs text-slate-500">{label}</p>
                </div>
              ))}
            </div>
          </Panel>
          <Panel className="p-6">
            <div className="flex items-center gap-3">
              <div className="rounded-xl bg-rose-50 p-3 text-rose-600">
                <PatientIcon name="heart" />
              </div>
              <div>
                <h3 className="font-bold text-slate-900">Health summary</h3>
                <p className="text-xs text-slate-500">Clinical information</p>
              </div>
            </div>
            <div className="mt-5 space-y-3">
              {["Blood group", "Known allergies", "Medical conditions"].map(
                (x) => (
                  <div
                    key={x}
                    className="flex justify-between border-b border-slate-100 pb-3 text-sm"
                  >
                    <span className="text-slate-500">{x}</span>
                    <span className="font-semibold text-slate-700">
                      Not available
                    </span>
                  </div>
                )
              )}
            </div>
          </Panel>
        </div>
      </div>
    </div>
  )
}

/* 07 — TIMELINE */

export function PatientTimelinePage() {
  const events = [
    {
      title: "Patient registration",
      description: "Patient record creation event",
      icon: "user",
      color: "bg-teal-50 text-teal-700",
    },
    {
      title: "Clinical encounter",
      description: "Consultation and visit history",
      icon: "calendar",
      color: "bg-blue-50 text-blue-700",
    },
    {
      title: "Prescription event",
      description: "Medication history and updates",
      icon: "pill",
      color: "bg-violet-50 text-violet-700",
    },
    {
      title: "Diagnostic event",
      description: "Test and report history",
      icon: "flask",
      color: "bg-amber-50 text-amber-700",
    },
  ] as const

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient record / History"
        title="Clinical timeline"
        description="A chronological view of patient activity, care events and record updates."
      />
      <PatientDetailHeader active="timeline" />
      <div className="grid gap-5 lg:grid-cols-[1fr_280px]">
        <Panel className="p-5 sm:p-7">
          <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-5">
            <div>
              <h3 className="font-bold text-slate-900">Patient journey</h3>
              <p className="mt-1 text-xs text-slate-500">
                Chronological clinical activity
              </p>
            </div>
            <select className="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600">
              <option>All events</option>
              <option>Clinical</option>
              <option>Administrative</option>
            </select>
          </div>
          <div className="relative mt-7 space-y-7">
            <div className="absolute top-5 bottom-5 left-[19px] w-px bg-slate-200" />
            {events.map((event) => (
              <div key={event.title} className="relative flex gap-4">
                <div
                  className={`z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ring-4 ring-white ${event.color}`}
                >
                  <PatientIcon name={event.icon} size={18} />
                </div>
                <div className="min-w-0 flex-1 rounded-xl border border-slate-100 p-4">
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <p className="text-sm font-bold text-slate-800">
                      {event.title}
                    </p>
                    <span className="text-[11px] font-semibold text-slate-400">
                      No date available
                    </span>
                  </div>
                  <p className="mt-1 text-xs text-slate-500">
                    {event.description}
                  </p>
                  <p className="mt-3 text-xs text-slate-400">
                    No event record loaded
                  </p>
                </div>
              </div>
            ))}
          </div>
        </Panel>
        <Panel className="h-fit p-5">
          <h3 className="font-bold text-slate-900">Timeline filters</h3>
          <div className="mt-5 space-y-3">
            {[
              "Clinical encounters",
              "Prescriptions",
              "Diagnostics",
              "Profile updates",
              "Access events",
            ].map((x) => (
              <label
                key={x}
                className="flex items-center gap-3 text-sm text-slate-600"
              >
                <input
                  type="checkbox"
                  defaultChecked
                  className="h-4 w-4 rounded border-slate-300 accent-teal-700"
                />
                {x}
              </label>
            ))}
          </div>
          <div className="mt-6 rounded-xl bg-teal-50 p-4">
            <p className="text-xs font-bold text-teal-800">Timeline overview</p>
            <p className="mt-1 text-2xl font-bold text-teal-950">0</p>
            <p className="text-xs text-teal-700">Events currently loaded</p>
          </div>
        </Panel>
      </div>
    </div>
  )
}

/* 08 — ENCOUNTERS */

export function PatientEncountersPage() {
  const [view, setView] = useState("All visits")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient record / Clinical"
        title="Clinical encounters"
        description="Consultation history, visit notes and clinical encounter records."
      />
      <PatientDetailHeader active="encounters" />
      <div className="grid gap-4 sm:grid-cols-3">
        {[
          ["Total encounters", "0", "calendar"],
          ["Completed visits", "0", "check"],
          ["Follow-ups", "0", "clock"],
        ].map(([label, value, icon]) => (
          <Panel key={label} className="p-5">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-sm text-slate-500">{label}</p>
                <p className="mt-2 text-3xl font-bold text-slate-950">
                  {value}
                </p>
              </div>
              <span className="rounded-xl bg-teal-50 p-3 text-teal-700">
                <PatientIcon name={icon as "calendar" | "check" | "clock"} />
              </span>
            </div>
          </Panel>
        ))}
      </div>
      <Panel>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-5">
          <div>
            <h3 className="font-bold text-slate-900">Encounter history</h3>
            <p className="mt-1 text-xs text-slate-500">
              Consultations and clinical visits
            </p>
          </div>
          <select
            value={view}
            onChange={(e) => setView(e.target.value)}
            className="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600"
          >
            <option>All visits</option>
            <option>Completed</option>
            <option>Follow-up</option>
            <option>Cancelled</option>
          </select>
        </div>
        <div className="hidden grid-cols-4 gap-3 bg-slate-50 px-5 py-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase sm:grid">
          <span>Date</span>
          <span>Visit type</span>
          <span>Provider</span>
          <span>Status</span>
        </div>
        <EmptyPanel
          icon="calendar"
          title="No encounters recorded"
          description="Clinical visits and consultation records will appear here when available."
        />
      </Panel>
    </div>
  )
}

/* 09 — HEALTH PROFILE */

export function PatientHealthProfilePage() {
  const groups = [
    {
      title: "Vital signs",
      subtitle: "Measurements and observations",
      icon: "activity",
      fields: [
        "Blood pressure",
        "Heart rate",
        "Temperature",
        "Respiratory rate",
        "Oxygen saturation",
        "Weight",
      ],
    },
    {
      title: "Medical background",
      subtitle: "Relevant clinical history",
      icon: "heart",
      fields: [
        "Medical conditions",
        "Surgical history",
        "Family history",
        "Known allergies",
      ],
    },
    {
      title: "Lifestyle and care",
      subtitle: "Additional health context",
      icon: "shield",
      fields: [
        "Current medications",
        "Lifestyle notes",
        "Immunization history",
        "Emergency information",
      ],
    },
  ] as const

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient record / Clinical summary"
        title="Health profile"
        description="A structured overview of patient vitals, conditions, allergies and health history."
      />
      <PatientDetailHeader active="health-profile" />
      <Panel className="overflow-hidden">
        <div className="flex items-center gap-3 border-b border-slate-100 p-5">
          <div className="rounded-xl bg-rose-50 p-3 text-rose-600">
            <PatientIcon name="heart" size={22} />
          </div>
          <div>
            <h3 className="font-bold text-slate-900">Clinical overview</h3>
            <p className="mt-1 text-xs text-slate-500">
              Patient health information summary
            </p>
          </div>
        </div>
        <div className="grid gap-3 p-5 sm:grid-cols-3">
          {[
            ["Blood group", "Not available"],
            ["Allergy status", "Not available"],
            ["Current conditions", "Not available"],
          ].map(([label, value]) => (
            <div key={label} className="rounded-xl bg-slate-50 p-4">
              <p className="text-xs font-medium text-slate-400">{label}</p>
              <p className="mt-2 text-sm font-bold text-slate-700">{value}</p>
            </div>
          ))}
        </div>
      </Panel>
      {groups.map((group) => (
        <Panel key={group.title} className="p-5 sm:p-6">
          <div className="mb-5 flex items-center gap-3">
            <div className="rounded-xl bg-teal-50 p-3 text-teal-700">
              <PatientIcon name={group.icon} size={21} />
            </div>
            <div>
              <h3 className="font-bold text-slate-900">{group.title}</h3>
              <p className="mt-1 text-xs text-slate-500">{group.subtitle}</p>
            </div>
          </div>
          <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {group.fields.map((field) => (
              <div
                key={field}
                className="rounded-xl border border-slate-100 p-4"
              >
                <p className="text-xs text-slate-400">{field}</p>
                <p className="mt-2 text-sm font-semibold text-slate-600">
                  Not available
                </p>
              </div>
            ))}
          </div>
        </Panel>
      ))}
    </div>
  )
}

/* 10 — PRESCRIPTIONS */

export function PatientPrescriptionsPage() {
  const [filter, setFilter] = useState("All prescriptions")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient record / Medication"
        title="Prescriptions"
        description="Medication orders, dosage instructions and prescription history."
      />
      <PatientDetailHeader active="prescriptions" />
      <Panel className="overflow-hidden">
        <div className="bg-gradient-to-r from-violet-950 to-indigo-900 p-6 text-white sm:p-8">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
              <div className="mb-3 inline-flex rounded-xl bg-white/10 p-3 text-violet-100">
                <PatientIcon name="pill" size={25} />
              </div>
              <h2 className="text-2xl font-bold">Medication history</h2>
              <p className="mt-2 text-sm text-violet-100/70">
                Review prescribed medications and instructions.
              </p>
            </div>
            <div className="rounded-2xl border border-white/10 bg-white/10 p-5 sm:min-w-36">
              <p className="text-xs text-violet-100/70">Total prescriptions</p>
              <p className="mt-2 text-4xl font-bold">0</p>
            </div>
          </div>
        </div>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-5">
          <div>
            <h3 className="font-bold text-slate-900">Prescription records</h3>
            <p className="mt-1 text-xs text-slate-500">
              Medication and dosage history
            </p>
          </div>
          <select
            value={filter}
            onChange={(e) => setFilter(e.target.value)}
            className="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600"
          >
            <option>All prescriptions</option>
            <option>Active</option>
            <option>Completed</option>
            <option>Discontinued</option>
          </select>
        </div>
        <div className="grid gap-3 p-5 sm:grid-cols-3">
          {["Medication", "Dosage", "Prescribed date"].map((x) => (
            <div key={x} className="rounded-xl bg-slate-50 p-4">
              <p className="text-xs text-slate-400">{x}</p>
              <p className="mt-2 text-sm font-semibold text-slate-600">
                Not available
              </p>
            </div>
          ))}
        </div>
        <EmptyPanel
          icon="pill"
          title="No prescription records"
          description="Prescriptions will appear here when they are available for this patient."
        />
      </Panel>
    </div>
  )
}

/* 11 — DIAGNOSTICS */

export function PatientDiagnosticsPage() {
  const [category, setCategory] = useState("All tests")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient record / Laboratory"
        title="Diagnostics"
        description="Diagnostic orders, laboratory reports and test result history."
      />
      <PatientDetailHeader active="diagnostics" />
      <div className="grid gap-4 sm:grid-cols-3">
        {[
          ["Total tests", "0", "flask"],
          ["Reports available", "0", "file"],
          ["Pending results", "0", "clock"],
        ].map(([label, value, icon]) => (
          <Panel key={label} className="p-5">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-sm text-slate-500">{label}</p>
                <p className="mt-2 text-3xl font-bold text-slate-950">
                  {value}
                </p>
              </div>
              <span className="rounded-xl bg-blue-50 p-3 text-blue-700">
                <PatientIcon name={icon as "flask" | "file" | "clock"} />
              </span>
            </div>
          </Panel>
        ))}
      </div>
      <Panel>
        <div className="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h3 className="font-bold text-slate-900">Diagnostic records</h3>
            <p className="mt-1 text-xs text-slate-500">
              Tests, results and reports
            </p>
          </div>
          <select
            value={category}
            onChange={(e) => setCategory(e.target.value)}
            className="rounded-xl border border-slate-200 px-3 py-2.5 text-sm text-slate-600"
          >
            <option>All tests</option>
            <option>Laboratory</option>
            <option>Imaging</option>
            <option>Pathology</option>
            <option>Other</option>
          </select>
        </div>
        <div className="hidden grid-cols-4 gap-3 bg-slate-50 px-5 py-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase sm:grid">
          <span>Test / report</span>
          <span>Category</span>
          <span>Requested date</span>
          <span>Result status</span>
        </div>
        <EmptyPanel
          icon="flask"
          title="No diagnostic reports"
          description="Diagnostic orders and test results will appear here when available."
        />
      </Panel>
      <Panel className="flex items-start gap-4 border-blue-100 bg-blue-50/50 p-5">
        <div className="rounded-xl bg-white p-3 text-blue-700">
          <PatientIcon name="shield" size={21} />
        </div>
        <div>
          <h3 className="text-sm font-bold text-slate-800">
            Clinical result integrity
          </h3>
          <p className="mt-1 text-xs leading-5 text-slate-500">
            Diagnostic results should be reviewed in their original clinical
            context and verified against the authorized report.
          </p>
        </div>
      </Panel>
    </div>
  )
}

/* 12 — ACCESS */

export function PatientAccessPage() {
  const [tab, setTab] = useState("Permissions")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Patient record / Privacy"
        title="Patient access control"
        description="Review record-sharing permissions, authorized access and privacy activity."
      />
      <PatientDetailHeader active="access" />
      <Panel className="overflow-hidden">
        <div className="bg-gradient-to-br from-slate-950 via-slate-900 to-teal-950 p-6 text-white sm:p-8">
          <div className="flex flex-col gap-5 sm:flex-row sm:items-center">
            <div className="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-teal-200">
              <PatientIcon name="shield" size={31} />
            </div>
            <div className="flex-1">
              <p className="text-xs font-bold tracking-widest text-teal-200 uppercase">
                Privacy & security
              </p>
              <h2 className="mt-1 text-2xl font-bold">
                Patient access governance
              </h2>
              <p className="mt-2 max-w-xl text-sm leading-6 text-slate-300">
                Manage authorized access to patient information with clear
                permission boundaries.
              </p>
            </div>
            <div className="rounded-xl border border-white/10 bg-white/5 px-5 py-4">
              <p className="text-xs text-slate-400">Access entries</p>
              <p className="mt-1 text-3xl font-bold">0</p>
            </div>
          </div>
        </div>
        <div className="flex gap-2 overflow-x-auto border-b border-slate-100 p-4">
          {["Permissions", "Access history", "Shared records"].map((x) => (
            <button
              key={x}
              onClick={() => setTab(x)}
              className={`shrink-0 rounded-xl px-4 py-2.5 text-xs font-bold ${tab === x ? "bg-teal-700 text-white" : "bg-slate-100 text-slate-600 hover:bg-slate-200"}`}
            >
              {x}
            </button>
          ))}
        </div>
        {tab === "Permissions" && (
          <>
            <div className="hidden grid-cols-4 gap-3 bg-slate-50 px-5 py-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase sm:grid">
              <span>Principal / user</span>
              <span>Permission</span>
              <span>Scope</span>
              <span>Status</span>
            </div>
            <EmptyPanel
              icon="lock"
              title="No access permissions loaded"
              description="Authorized users and permission assignments will be listed here."
            />
          </>
        )}
        {tab === "Access history" && (
          <EmptyPanel
            icon="clock"
            title="No access history"
            description="Access events will appear here when audit records are available."
          />
        )}
        {tab === "Shared records" && (
          <EmptyPanel
            icon="file"
            title="No shared records"
            description="Records shared with authorized parties will appear here."
          />
        )}
      </Panel>
      <div className="grid gap-4 sm:grid-cols-3">
        {[
          [
            "Identity verification",
            "Confirm the correct patient identity.",
            "user",
          ],
          ["Least privilege", "Grant only necessary permissions.", "lock"],
          ["Auditability", "Keep a clear access history.", "file"],
        ].map(([title, description, icon]) => (
          <Panel key={title} className="p-5">
            <div className="mb-3 inline-flex rounded-xl bg-teal-50 p-3 text-teal-700">
              <PatientIcon name={icon as "user" | "lock" | "file"} />
            </div>
            <h3 className="text-sm font-bold text-slate-900">{title}</h3>
            <p className="mt-1 text-xs leading-5 text-slate-500">
              {description}
            </p>
          </Panel>
        ))}
      </div>
    </div>
  )
}
