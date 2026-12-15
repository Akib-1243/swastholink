"use client"

import { useState, type ReactNode } from "react"
import Link from "next/link"
import { useParams } from "next/navigation"
import { CareIcon, type CareIconName } from "@/components/clinical/care-icons"

function useCarePaths() {
  const params = useParams<{
    workspaceId: string
    prescriptionId?: string
    orderId?: string
    resultId?: string
  }>()

  const base = `/w/${params.workspaceId}`
  return {
    prescriptions: `${base}/prescriptions`,
    prescription: `${base}/prescriptions/${params.prescriptionId ?? ""}`,
    diagnostics: `${base}/diagnostics`,
    orders: `${base}/diagnostics/orders`,
    order: `${base}/diagnostics/orders/${params.orderId ?? ""}`,
    reports: `${base}/diagnostics/reports`,
    results: `${base}/diagnostics/results`,
    result: `${base}/diagnostics/results/${params.resultId ?? ""}`,
  }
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
    <div className="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <p className="text-xs font-bold tracking-[.18em] text-teal-700 uppercase">
          {eyebrow}
        </p>
        <h1 className="mt-2 text-3xl font-semibold tracking-tight text-slate-900">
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

function Button({
  children,
  onClick,
  secondary = false,
}: {
  children: ReactNode
  onClick?: () => void
  secondary?: boolean
}) {
  return (
    <button
      type="button"
      onClick={onClick}
      className={`inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition ${
        secondary
          ? "border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
          : "bg-teal-700 text-white shadow-sm hover:bg-teal-800"
      }`}
    >
      {children}
    </button>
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

function Empty({
  icon,
  title,
  description,
}: {
  icon: CareIconName
  title: string
  description: string
}) {
  return (
    <div className="flex flex-col items-center justify-center px-5 py-14 text-center">
      <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
        <CareIcon name={icon} size={26} />
      </div>
      <h3 className="text-sm font-semibold text-slate-800">{title}</h3>
      <p className="mt-2 max-w-sm text-sm leading-6 text-slate-500">
        {description}
      </p>
    </div>
  )
}

function Stat({
  label,
  value,
  icon,
  tone = "teal",
}: {
  label: string
  value: string
  icon: CareIconName
  tone?: string
}) {
  const tones: Record<string, string> = {
    teal: "bg-teal-50 text-teal-700",
    blue: "bg-blue-50 text-blue-700",
    violet: "bg-violet-50 text-violet-700",
    orange: "bg-orange-50 text-orange-700",
    rose: "bg-rose-50 text-rose-700",
  }

  return (
    <Panel className="p-5">
      <div className="flex items-start justify-between">
        <div>
          <p className="text-sm text-slate-500">{label}</p>
          <p className="mt-3 text-3xl font-semibold text-slate-900">{value}</p>
          <p className="mt-1 text-xs text-slate-400">Available records</p>
        </div>
        <div className={`rounded-xl p-3 ${tones[tone] ?? tones.teal}`}>
          <CareIcon name={icon} size={21} />
        </div>
      </div>
    </Panel>
  )
}

function SearchBox({ placeholder }: { placeholder: string }) {
  return (
    <div className="relative">
      <CareIcon
        name="search"
        size={17}
        className="absolute top-3 left-3 text-slate-400"
      />
      <input
        placeholder={placeholder}
        className="w-full rounded-xl border border-slate-200 py-2.5 pr-3 pl-9 text-sm outline-none focus:border-teal-500 sm:w-64"
      />
    </div>
  )
}

/* 1. PRESCRIPTION LIST — medication workspace */

export function PrescriptionListPage() {
  const paths = useCarePaths()
  const [filter, setFilter] = useState("all")

  return (
    <div className="space-y-6">
      <div className="overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-950 via-violet-950 to-slate-900 p-6 text-white sm:p-8">
        <div className="flex flex-col justify-between gap-6 md:flex-row md:items-center">
          <div className="max-w-xl">
            <div className="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-violet-100">
              <CareIcon name="shield" size={15} /> Medication management
            </div>
            <h1 className="text-3xl font-semibold sm:text-4xl">
              Prescriptions
            </h1>
            <p className="mt-3 text-sm leading-6 text-violet-100/75">
              Manage medication orders, prescription history and treatment
              instructions in one workspace.
            </p>
            <div className="mt-6 flex flex-wrap gap-3">
              <Button
                onClick={() =>
                  window.alert(
                    "Connect the prescription API to create a prescription."
                  )
                }
              >
                <CareIcon name="plus" size={17} /> New prescription
              </Button>
              <Link
                href={paths.prescriptions}
                className="inline-flex items-center gap-2 rounded-xl border border-white/20 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10"
              >
                View history <CareIcon name="arrow" size={16} />
              </Link>
            </div>
          </div>
          <div className="flex h-32 w-32 items-center justify-center self-center rounded-full border border-white/15 bg-white/10 md:mr-8">
            <CareIcon name="pill" size={62} className="text-violet-100" />
          </div>
        </div>
        <div className="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
          {[
            ["All prescriptions", "—"],
            ["Active", "—"],
            ["Pending", "—"],
            ["Completed", "—"],
          ].map(([label, value]) => (
            <div
              key={label}
              className="rounded-2xl border border-white/10 bg-white/10 p-4"
            >
              <p className="text-xs text-violet-100/70">{label}</p>
              <p className="mt-2 text-2xl font-semibold">{value}</p>
            </div>
          ))}
        </div>
      </div>

      <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
          <h2 className="text-lg font-semibold text-slate-900">
            Prescription register
          </h2>
          <p className="mt-1 text-sm text-slate-500">
            Medication orders and prescription records
          </p>
        </div>
        <div className="flex flex-col gap-2 sm:flex-row">
          <SearchBox placeholder="Search prescriptions..." />
          <select
            value={filter}
            onChange={(e) => setFilter(e.target.value)}
            className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600"
          >
            <option value="all">All statuses</option>
            <option value="active">Active</option>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
          </select>
        </div>
      </div>

      <Panel className="overflow-hidden">
        <div className="grid grid-cols-[1.4fr_1fr_1fr_1fr_auto] gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
          <span>Prescription</span>
          <span>Patient</span>
          <span>Created</span>
          <span>Status</span>
          <span />
        </div>
        <Empty
          icon="prescription"
          title={`No ${filter === "all" ? "" : filter + " "}prescriptions found`}
          description="Prescription records will appear here when they are available from the clinical system."
        />
      </Panel>

      <div className="grid gap-4 md:grid-cols-3">
        {[
          [
            "Medication safety",
            "Review allergies, interactions and contraindications before prescribing.",
            "shield",
          ],
          [
            "Prescription history",
            "Keep track of medication changes and previous orders.",
            "clock",
          ],
          [
            "Treatment instructions",
            "Make dosage, frequency and duration easy to review.",
            "file",
          ],
        ].map(([title, description, icon]) => (
          <Panel key={title} className="p-5">
            <div className="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
              <CareIcon name={icon as CareIconName} />
            </div>
            <h3 className="font-semibold text-slate-800">{title}</h3>
            <p className="mt-2 text-sm leading-6 text-slate-500">
              {description}
            </p>
          </Panel>
        ))}
      </div>
    </div>
  )
}

/* 2. PRESCRIPTION DETAILS — prescription document */

export function PrescriptionDetailPage() {
  const paths = useCarePaths()
  const [tab, setTab] = useState("medications")

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center gap-2 text-sm text-slate-400">
        <Link href={paths.prescriptions} className="hover:text-teal-700">
          Prescriptions
        </Link>
        <CareIcon name="chevron" size={14} />
        <span className="font-medium text-slate-700">Prescription details</span>
      </div>

      <Panel className="overflow-hidden">
        <div className="bg-gradient-to-r from-violet-950 to-indigo-900 p-6 text-white sm:p-8">
          <div className="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
            <div>
              <div className="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs text-violet-100">
                <CareIcon name="prescription" size={14} /> Medication order
              </div>
              <h1 className="mt-4 text-3xl font-semibold">
                Prescription details
              </h1>
              <p className="mt-2 text-sm text-violet-100/70">
                Prescription record and medication instructions
              </p>
            </div>
            <div className="flex gap-2">
              <Button
                secondary
                onClick={() =>
                  window.alert(
                    "Connect prescription printing to generate a document."
                  )
                }
              >
                <CareIcon name="printer" size={16} /> Print
              </Button>
              <Button
                onClick={() =>
                  window.alert(
                    "Connect the prescription API to edit this record."
                  )
                }
              >
                <CareIcon name="file" size={16} /> Edit
              </Button>
            </div>
          </div>
          <div className="mt-8 grid gap-4 border-t border-white/10 pt-5 sm:grid-cols-3">
            <div>
              <p className="text-xs text-violet-200/60">Prescription ID</p>
              <p className="mt-1 font-medium">Not loaded</p>
            </div>
            <div>
              <p className="text-xs text-violet-200/60">Patient</p>
              <p className="mt-1 font-medium">Not linked</p>
            </div>
            <div>
              <p className="text-xs text-violet-200/60">Prescription date</p>
              <p className="mt-1 font-medium">Not available</p>
            </div>
          </div>
        </div>

        <div className="grid gap-4 border-b border-slate-100 p-5 sm:grid-cols-3">
          {[
            ["Prescriber", "Not available", "user"],
            ["Pharmacy", "Not assigned", "bottle"],
            ["Prescription status", "Unavailable", "clock"],
          ].map(([label, value, icon]) => (
            <div key={label} className="flex items-center gap-3">
              <div className="rounded-xl bg-slate-100 p-3 text-slate-600">
                <CareIcon name={icon as CareIconName} />
              </div>
              <div>
                <p className="text-xs text-slate-400">{label}</p>
                <p className="mt-1 text-sm font-semibold text-slate-800">
                  {value}
                </p>
              </div>
            </div>
          ))}
        </div>

        <div className="flex gap-2 overflow-x-auto border-b border-slate-100 px-5">
          {(
            [
              ["medications", "Medication items"],
              ["instructions", "Instructions"],
              ["history", "Change history"],
            ] as const
          ).map(([key, label]) => (
            <button
              key={key}
              type="button"
              onClick={() => setTab(key)}
              className={`border-b-2 px-3 py-4 text-sm font-semibold whitespace-nowrap ${tab === key ? "border-violet-700 text-violet-800" : "border-transparent text-slate-500"}`}
            >
              {label}
            </button>
          ))}
        </div>

        <div className="p-5 sm:p-7">
          {tab === "medications" && (
            <>
              <h2 className="font-semibold text-slate-900">
                Prescribed medications
              </h2>
              <div className="mt-4 grid grid-cols-[1.3fr_1fr_1fr_1fr] gap-3 rounded-t-xl bg-slate-50 px-4 py-3 text-[11px] font-bold text-slate-400 uppercase">
                <span>Medication</span>
                <span>Dosage</span>
                <span>Frequency</span>
                <span>Duration</span>
              </div>
              <Empty
                icon="pill"
                title="No medication items loaded"
                description="Medication details will appear here when the prescription record is connected."
              />
            </>
          )}
          {tab === "instructions" && (
            <Empty
              icon="file"
              title="No instructions available"
              description="Patient-facing medication instructions will appear here."
            />
          )}
          {tab === "history" && (
            <Empty
              icon="clock"
              title="No change history"
              description="Prescription updates and status changes will appear here."
            />
          )}
        </div>
      </Panel>

      <Panel className="flex gap-3 bg-amber-50/70 p-5">
        <CareIcon name="alert" className="shrink-0 text-amber-700" size={22} />
        <div>
          <h3 className="text-sm font-semibold text-slate-800">
            Medication safety review
          </h3>
          <p className="mt-1 text-sm leading-6 text-slate-600">
            Verify the patient, medication, dosage, route, frequency, duration
            and allergy information before authorizing a prescription.
          </p>
        </div>
      </Panel>
    </div>
  )
}

/* 3. DIAGNOSTIC ORDERS — lab and imaging order workspace */

export function DiagnosticOrdersPage() {
  const paths = useCarePaths()
  const [category, setCategory] = useState("all")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Diagnostics / test management"
        title="Diagnostic orders"
        description="Manage laboratory, imaging and other diagnostic requests across the care workflow."
        action={
          <Button
            onClick={() =>
              window.alert(
                "Connect the diagnostic orders API to create an order."
              )
            }
          >
            <CareIcon name="plus" size={17} /> New order
          </Button>
        }
      />

      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <Stat label="Total orders" value="—" icon="tube" />
        <Stat label="Pending" value="—" icon="clock" tone="orange" />
        <Stat label="In progress" value="—" icon="activity" tone="blue" />
        <Stat label="Completed" value="—" icon="check" tone="teal" />
      </div>

      <div className="grid gap-5 xl:grid-cols-[minmax(0,1fr)_280px]">
        <Panel className="overflow-hidden">
          <div className="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
            <div>
              <h2 className="font-semibold text-slate-900">Order queue</h2>
              <p className="mt-1 text-xs text-slate-500">
                Diagnostic requests and their workflow status
              </p>
            </div>
            <SearchBox placeholder="Search orders..." />
          </div>
          <div className="flex flex-wrap gap-2 px-5 pt-4">
            {(
              [
                ["all", "All orders"],
                ["lab", "Laboratory"],
                ["imaging", "Imaging"],
                ["other", "Other"],
              ] as const
            ).map(([key, label]) => (
              <button
                key={key}
                type="button"
                onClick={() => setCategory(key)}
                className={`rounded-lg px-3 py-2 text-xs font-semibold ${category === key ? "bg-teal-700 text-white" : "bg-slate-100 text-slate-600"}`}
              >
                {label}
              </button>
            ))}
          </div>
          <div className="mt-4 grid grid-cols-[1.2fr_1fr_1fr_1fr_auto] gap-3 border-y border-slate-100 bg-slate-50 px-5 py-3 text-[11px] font-bold text-slate-400 uppercase">
            <span>Order</span>
            <span>Patient</span>
            <span>Category</span>
            <span>Status</span>
            <span />
          </div>
          <Empty
            icon="tube"
            title={`No ${category === "all" ? "" : category + " "}orders found`}
            description="Diagnostic orders will appear here when available."
          />
        </Panel>

        <div className="space-y-4">
          <Panel className="bg-gradient-to-br from-cyan-950 to-teal-900 p-5 text-white">
            <CareIcon name="flask" size={30} className="text-cyan-200" />
            <h3 className="mt-4 text-lg font-semibold">Diagnostic workflow</h3>
            <p className="mt-2 text-sm leading-6 text-teal-100/75">
              Track an order from request and collection through processing and
              final result.
            </p>
            <div className="mt-5 space-y-3">
              {["Requested", "Collected", "Processing", "Reported"].map(
                (label, index) => (
                  <div
                    key={label}
                    className="flex items-center gap-3 text-sm text-teal-50"
                  >
                    <span className="flex h-6 w-6 items-center justify-center rounded-full border border-white/20 text-xs">
                      {index + 1}
                    </span>
                    {label}
                  </div>
                )
              )}
            </div>
          </Panel>
          <Panel className="p-5">
            <h3 className="font-semibold text-slate-800">Quick links</h3>
            <div className="mt-4 space-y-3">
              <Link
                href={paths.reports}
                className="flex items-center justify-between text-sm text-slate-600 hover:text-teal-700"
              >
                Reports <CareIcon name="arrow" size={16} />
              </Link>
              <Link
                href={paths.results}
                className="flex items-center justify-between text-sm text-slate-600 hover:text-teal-700"
              >
                Results <CareIcon name="arrow" size={16} />
              </Link>
            </div>
          </Panel>
        </div>
      </div>
    </div>
  )
}

/* 4. ORDER DETAILS — order tracking */

export function DiagnosticOrderDetailPage() {
  const paths = useCarePaths()
  const [tab, setTab] = useState("overview")

  return (
    <div className="space-y-6">
      <div className="flex items-center gap-2 text-sm text-slate-400">
        <Link href={paths.orders} className="hover:text-teal-700">
          Diagnostic orders
        </Link>
        <CareIcon name="chevron" size={14} />
        <span className="text-slate-700">Order details</span>
      </div>

      <Panel className="overflow-hidden">
        <div className="bg-gradient-to-r from-cyan-950 to-blue-950 p-6 text-white sm:p-8">
          <div className="flex flex-col justify-between gap-4 sm:flex-row">
            <div>
              <p className="text-xs font-bold tracking-widest text-cyan-200 uppercase">
                Diagnostic request
              </p>
              <h1 className="mt-2 text-3xl font-semibold">Order details</h1>
              <p className="mt-2 text-sm text-cyan-100/70">
                Review test information and processing status.
              </p>
            </div>
            <span className="h-fit rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs text-cyan-100">
              Status unavailable
            </span>
          </div>
          <div className="mt-8 grid gap-4 border-t border-white/10 pt-5 sm:grid-cols-3">
            <div>
              <p className="text-xs text-cyan-100/60">Order reference</p>
              <p className="mt-1 font-medium">Not loaded</p>
            </div>
            <div>
              <p className="text-xs text-cyan-100/60">Patient</p>
              <p className="mt-1 font-medium">Not linked</p>
            </div>
            <div>
              <p className="text-xs text-cyan-100/60">Requested date</p>
              <p className="mt-1 font-medium">Not available</p>
            </div>
          </div>
        </div>

        <div className="grid grid-cols-2 gap-3 border-b border-slate-100 p-5 sm:grid-cols-4">
          {[
            ["Test category", "Not set", "flask"],
            ["Ordering clinician", "Not assigned", "user"],
            ["Priority", "Not set", "alert"],
            ["Specimen", "Not recorded", "tube"],
          ].map(([label, value, icon]) => (
            <div key={label} className="rounded-xl bg-slate-50 p-4">
              <CareIcon name={icon as CareIconName} className="text-cyan-700" />
              <p className="mt-3 text-xs text-slate-400">{label}</p>
              <p className="mt-1 text-sm font-semibold text-slate-700">
                {value}
              </p>
            </div>
          ))}
        </div>

        <div className="flex gap-2 overflow-x-auto border-b border-slate-100 px-5">
          {(
            [
              ["overview", "Overview"],
              ["specimen", "Specimen"],
              ["status", "Workflow"],
              ["results", "Results"],
            ] as const
          ).map(([key, label]) => (
            <button
              key={key}
              type="button"
              onClick={() => setTab(key)}
              className={`border-b-2 px-3 py-4 text-sm font-semibold whitespace-nowrap ${tab === key ? "border-cyan-700 text-cyan-800" : "border-transparent text-slate-500"}`}
            >
              {label}
            </button>
          ))}
        </div>

        <div className="p-5 sm:p-7">
          {tab === "overview" && (
            <Empty
              icon="file"
              title="Order information not loaded"
              description="The diagnostic request details will appear when the order record is available."
            />
          )}
          {tab === "specimen" && (
            <Empty
              icon="tube"
              title="No specimen information"
              description="Specimen type, collection details and handling information will appear here."
            />
          )}
          {tab === "status" && (
            <div className="mx-auto max-w-xl py-5">
              {[
                "Order created",
                "Specimen collected",
                "Processing started",
                "Result verified",
              ].map((label, index) => (
                <div key={label} className="flex gap-4 pb-7 last:pb-0">
                  <div className="flex flex-col items-center">
                    <span className="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-500">
                      {index + 1}
                    </span>
                    {index !== 3 && (
                      <span className="mt-2 h-9 w-px bg-slate-200" />
                    )}
                  </div>
                  <div className="pt-1">
                    <p className="font-semibold text-slate-800">{label}</p>
                    <p className="mt-1 text-xs text-slate-400">
                      No event recorded
                    </p>
                  </div>
                </div>
              ))}
            </div>
          )}
          {tab === "results" && (
            <Empty
              icon="report"
              title="No results linked"
              description="Results associated with this diagnostic order will appear here."
            />
          )}
        </div>
      </Panel>
    </div>
  )
}

/* 5. REPORTS — report library */

export function DiagnosticReportsPage() {
  const [type, setType] = useState("all")

  return (
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-gradient-to-r from-slate-950 to-indigo-950 p-6 text-white sm:p-8">
        <div className="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
          <div>
            <p className="text-xs font-bold tracking-widest text-indigo-200 uppercase">
              Diagnostics / document library
            </p>
            <h1 className="mt-2 text-3xl font-semibold">Diagnostic reports</h1>
            <p className="mt-2 max-w-xl text-sm leading-6 text-slate-300">
              A central library for reviewing verified diagnostic reports and
              clinical documents.
            </p>
          </div>
          <div className="flex h-24 w-24 items-center justify-center rounded-3xl border border-white/10 bg-white/10">
            <CareIcon name="report" size={45} className="text-indigo-100" />
          </div>
        </div>
      </div>

      <div className="grid gap-4 sm:grid-cols-3">
        <Stat label="All reports" value="—" icon="file" />
        <Stat label="Verified reports" value="—" icon="shield" tone="teal" />
        <Stat label="Awaiting review" value="—" icon="clock" tone="orange" />
      </div>

      <Panel className="overflow-hidden">
        <div className="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
          <div>
            <h2 className="font-semibold text-slate-900">Report library</h2>
            <p className="mt-1 text-xs text-slate-500">
              Browse diagnostic documents by type
            </p>
          </div>
          <div className="flex flex-col gap-2 sm:flex-row">
            <SearchBox placeholder="Search reports..." />
            <select
              value={type}
              onChange={(e) => setType(e.target.value)}
              className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600"
            >
              <option value="all">All report types</option>
              <option value="laboratory">Laboratory</option>
              <option value="imaging">Imaging</option>
              <option value="pathology">Pathology</option>
            </select>
          </div>
        </div>
        <div className="grid grid-cols-[1.4fr_1fr_1fr_1fr_auto] gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3 text-[11px] font-bold text-slate-400 uppercase">
          <span>Report</span>
          <span>Patient</span>
          <span>Report type</span>
          <span>Date</span>
          <span />
        </div>
        <Empty
          icon="report"
          title={`No ${type === "all" ? "" : type + " "}reports available`}
          description="Diagnostic reports will be listed here when they are accessible."
        />
      </Panel>
    </div>
  )
}

/* 6. RESULTS — result review dashboard */

export function DiagnosticResultsPage() {
  const paths = useCarePaths()
  const [status, setStatus] = useState("all")

  return (
    <div className="space-y-6">
      <Heading
        eyebrow="Diagnostics / clinical findings"
        title="Diagnostic results"
        description="Review laboratory findings, imaging results and verified diagnostic observations."
        action={
          <Button
            secondary
            onClick={() =>
              window.alert("Connect the results API to export results.")
            }
          >
            <CareIcon name="download" size={17} /> Export results
          </Button>
        }
      />

      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <Stat label="Total results" value="—" icon="activity" />
        <Stat label="Awaiting review" value="—" icon="clock" tone="orange" />
        <Stat label="Verified" value="—" icon="check" tone="teal" />
        <Stat label="Flagged results" value="—" icon="alert" tone="rose" />
      </div>

      <Panel className="overflow-hidden">
        <div className="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
          <div>
            <h2 className="font-semibold text-slate-900">Results register</h2>
            <p className="mt-1 text-xs text-slate-500">
              Diagnostic results and review status
            </p>
          </div>
          <div className="flex flex-col gap-2 sm:flex-row">
            <SearchBox placeholder="Search results..." />
            <select
              value={status}
              onChange={(e) => setStatus(e.target.value)}
              className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600"
            >
              <option value="all">All results</option>
              <option value="pending">Pending review</option>
              <option value="verified">Verified</option>
              <option value="flagged">Flagged</option>
            </select>
          </div>
        </div>
        <div className="grid grid-cols-[1.3fr_1fr_1fr_1fr_auto] gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3 text-[11px] font-bold text-slate-400 uppercase">
          <span>Result</span>
          <span>Patient</span>
          <span>Value / summary</span>
          <span>Status</span>
          <span />
        </div>
        <Empty
          icon="activity"
          title={`No ${status === "all" ? "" : status + " "}results available`}
          description="Diagnostic findings will appear here when results are returned and linked."
        />
      </Panel>

      <Panel className="p-5">
        <div className="flex items-center gap-3">
          <div className="rounded-xl bg-rose-50 p-3 text-rose-700">
            <CareIcon name="alert" size={22} />
          </div>
          <div>
            <h3 className="font-semibold text-slate-800">
              Result review guidance
            </h3>
            <p className="mt-1 text-sm text-slate-500">
              Review abnormal flags, reference ranges and clinical context
              before taking action.
            </p>
          </div>
        </div>
      </Panel>
      <div className="text-right">
        <Link
          href={paths.reports}
          className="text-sm font-semibold text-teal-700 hover:text-teal-900"
        >
          Browse diagnostic reports →
        </Link>
      </div>
    </div>
  )
}

/* 7. RESULT DETAILS — detailed result review */

export function DiagnosticResultDetailPage() {
  const paths = useCarePaths()
  const [tab, setTab] = useState("summary")

  return (
    <div className="space-y-6">
      <div className="flex items-center gap-2 text-sm text-slate-400">
        <Link href={paths.results} className="hover:text-teal-700">
          Results
        </Link>
        <CareIcon name="chevron" size={14} />
        <span className="text-slate-700">Result details</span>
      </div>

      <Panel className="overflow-hidden">
        <div className="flex flex-col justify-between gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:p-8">
          <div className="flex items-center gap-4">
            <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-800">
              <CareIcon name="microscope" size={32} />
            </div>
            <div>
              <p className="text-xs font-bold tracking-widest text-cyan-700 uppercase">
                Diagnostic result
              </p>
              <h1 className="mt-1 text-2xl font-semibold text-slate-900">
                Result details
              </h1>
              <p className="mt-1 text-sm text-slate-500">
                Detailed findings and clinical review
              </p>
            </div>
          </div>
          <Button
            secondary
            onClick={() =>
              window.alert("Connect report export to download the result.")
            }
          >
            <CareIcon name="download" size={16} /> Download report
          </Button>
        </div>

        <div className="grid gap-4 border-b border-slate-100 bg-slate-50/70 p-5 sm:grid-cols-4">
          {[
            ["Result reference", "Not loaded"],
            ["Patient", "Not linked"],
            ["Test date", "Not available"],
            ["Verification", "Unavailable"],
          ].map(([label, value]) => (
            <div key={label}>
              <p className="text-xs text-slate-400">{label}</p>
              <p className="mt-1 text-sm font-semibold text-slate-700">
                {value}
              </p>
            </div>
          ))}
        </div>

        <div className="flex gap-2 overflow-x-auto border-b border-slate-100 px-5">
          {(
            [
              ["summary", "Summary"],
              ["findings", "Findings"],
              ["reference", "Reference ranges"],
              ["review", "Review history"],
            ] as const
          ).map(([key, label]) => (
            <button
              key={key}
              type="button"
              onClick={() => setTab(key)}
              className={`border-b-2 px-3 py-4 text-sm font-semibold whitespace-nowrap ${tab === key ? "border-cyan-700 text-cyan-800" : "border-transparent text-slate-500"}`}
            >
              {label}
            </button>
          ))}
        </div>

        <div className="p-5 sm:p-7">
          {tab === "summary" && (
            <div className="grid gap-4 md:grid-cols-2">
              <div className="rounded-2xl border border-slate-200 p-5">
                <p className="text-xs text-slate-400">Overall interpretation</p>
                <p className="mt-3 text-xl font-semibold text-slate-400">
                  Not available
                </p>
                <p className="mt-2 text-sm text-slate-500">
                  A verified clinical interpretation has not been loaded.
                </p>
              </div>
              <div className="rounded-2xl border border-slate-200 p-5">
                <p className="text-xs text-slate-400">Result status</p>
                <p className="mt-3 text-xl font-semibold text-slate-400">
                  Unavailable
                </p>
                <p className="mt-2 text-sm text-slate-500">
                  Verification status will appear with the result record.
                </p>
              </div>
            </div>
          )}
          {tab === "findings" && (
            <Empty
              icon="microscope"
              title="No findings loaded"
              description="Individual test findings and observations will appear here."
            />
          )}
          {tab === "reference" && (
            <Empty
              icon="activity"
              title="No reference ranges available"
              description="Reference intervals and units will be displayed when the result data is connected."
            />
          )}
          {tab === "review" && (
            <Empty
              icon="clock"
              title="No review history"
              description="Verification and review events will appear here."
            />
          )}
        </div>
      </Panel>

      <Panel className="flex gap-3 bg-blue-50/70 p-5">
        <CareIcon name="shield" className="shrink-0 text-blue-700" size={22} />
        <div>
          <h3 className="text-sm font-semibold text-slate-800">
            Clinical interpretation
          </h3>
          <p className="mt-1 text-sm leading-6 text-slate-600">
            Diagnostic results should be interpreted by an appropriately
            qualified clinician in the context of the patient's clinical
            presentation.
          </p>
        </div>
      </Panel>
    </div>
  )
}
