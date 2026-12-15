
"use client"

import { useState, type ReactNode } from "react"
import Link from "next/link"
import { useParams } from "next/navigation"

type IconName =
  | "users"
  | "calendar"
  | "activity"
  | "clock"
  | "chart"
  | "arrow"
  | "file"
  | "download"
  | "filter"

const icons: Record<IconName, ReactNode> = {
  users: (
    <>
      <circle cx="9" cy="8" r="4" />
      <path d="M2 21v-2a7 7 0 0 1 14 0v2M16 4a4 4 0 0 1 0 8M19 15a6 6 0 0 1 3 5v1" />
    </>
  ),
  calendar: (
    <>
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M16 3v4M8 3v4M3 11h18" />
    </>
  ),
  activity: <path d="M3 12h4l3-8 4 16 3-8h4" />,
  clock: (
    <>
      <circle cx="12" cy="12" r="9" />
      <path d="M12 7v5l3 2" />
    </>
  ),
  chart: (
    <>
      <path d="M3 3v18h18" />
      <path d="m7 14 4-4 4 3 5-7" />
    </>
  ),
  arrow: <path d="M7 17 17 7M7 7h10v10" />,
  file: (
    <>
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
      <path d="M14 2v6h6M8 13h8M8 17h8" />
    </>
  ),
  download: (
    <>
      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
      <path d="m7 10 5 5 5-5M12 15V3" />
    </>
  ),
  filter: (
    <>
      <path d="M4 5h16M7 12h10M10 19h4" />
    </>
  ),
}

function Icon({
  name,
  className = "size-5",
}: {
  name: IconName
  className?: string
}) {
  return (
    <svg
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.7"
      strokeLinecap="round"
      strokeLinejoin="round"
      className={className}
      aria-hidden="true"
    >
      {icons[name]}
    </svg>
  )
}

function MetricCard({
  title,
  description,
  icon,
  color,
}: {
  title: string
  description: string
  icon: IconName
  color: string
}) {
  return (
    <div className="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
      <div className="flex items-center justify-between">
        <p className="text-sm font-medium text-slate-500">{title}</p>
        <div className={`flex size-11 items-center justify-center rounded-xl ${color}`}>
          <Icon name={icon} />
        </div>
      </div>

      <div className="mt-6 flex items-end justify-between">
        <span className="text-3xl font-bold tracking-tight text-slate-900">—</span>
        <span className="text-[11px] font-medium text-slate-400">No data</span>
      </div>

      <p className="mt-2 text-xs text-slate-400">{description}</p>
    </div>
  )
}

function ChartGrid() {
  return (
    <svg
      viewBox="0 0 600 220"
      className="h-full min-h-[190px] w-full"
      fill="none"
      role="img"
      aria-label="Empty analytics chart"
    >
      {[30, 70, 110, 150, 190].map((y) => (
        <path
          key={y}
          d={`M40 ${y}H580`}
          stroke="#E2E8F0"
          strokeWidth="1"
          strokeDasharray="5 6"
        />
      ))}

      {[40, 175, 310, 445, 580].map((x) => (
        <path
          key={x}
          d={`M${x} 20V190`}
          stroke="#F1F5F9"
          strokeWidth="1"
        />
      ))}

      <path d="M40 190H580" stroke="#CBD5E1" strokeWidth="1.5" />
    </svg>
  )
}

function DonutIllustration() {
  return (
    <div className="relative flex size-40 items-center justify-center">
      <svg viewBox="0 0 160 160" className="size-full" fill="none">
        <circle cx="80" cy="80" r="58" stroke="#E2E8F0" strokeWidth="17" />
        <circle cx="80" cy="80" r="37" stroke="#F1F5F9" strokeWidth="1" />
        <path d="M80 22a58 58 0 0 1 58 58" stroke="#99E6D4" strokeWidth="17" strokeLinecap="round" />
        <path d="M138 80a58 58 0 0 1-58 58" stroke="#C4B5FD" strokeWidth="17" strokeLinecap="round" />
      </svg>
      <div className="absolute text-center">
        <p className="text-2xl font-bold text-slate-800">—</p>
        <p className="text-[10px] text-slate-400">No data</p>
      </div>
    </div>
  )
}

function AnalyticsPanel({
  title,
  subtitle,
  children,
}: {
  title: string
  subtitle: string
  children: ReactNode
}) {
  return (
    <section className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
      <div className="mb-5">
        <h2 className="text-base font-bold text-slate-900">{title}</h2>
        <p className="mt-1 text-xs text-slate-500">{subtitle}</p>
      </div>
      {children}
    </section>
  )
}

function EmptyChartMessage({ label }: { label: string }) {
  return (
    <div className="flex flex-col items-center justify-center py-5 text-center">
      <div className="flex size-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
        <Icon name="chart" className="size-5" />
      </div>
      <p className="mt-3 text-sm font-semibold text-slate-700">
        {label}
      </p>
      <p className="mt-1 max-w-xs text-xs leading-5 text-slate-400">
        Analytics data will appear here when the corresponding data source is connected.
      </p>
    </div>
  )
}

export default function AnalyticsPage() {
  const params = useParams<{ workspaceId: string }>()
  const scope = `/w/${encodeURIComponent(params.workspaceId)}`

  const [period, setPeriod] = useState("30 days")

  const periods = ["7 days", "30 days", "90 days", "12 months"]

  return (
    <main className="min-h-screen bg-[#f5f8fa]">
      <div className="mx-auto max-w-[1600px] space-y-7 p-4 sm:p-6 lg:p-8">

        {/* Hero */}
        <section className="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073B40] via-[#075E60] to-[#087F75] p-7 text-white shadow-lg sm:p-9">
          <div className="absolute -right-16 -top-28 size-80 rounded-full border border-white/10" />
          <div className="absolute -right-5 -top-16 size-64 rounded-full border border-white/10" />

          <div className="relative z-10 grid items-center gap-6 lg:grid-cols-[1fr_280px]">
            <div>
              <div className="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[11px] font-bold tracking-widest text-teal-100">
                <Icon name="chart" className="size-4" />
                PRACTICE INTELLIGENCE
              </div>

              <h1 className="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">
                Analytics overview
              </h1>

              <p className="mt-3 max-w-xl text-sm leading-7 text-teal-50/80">
                Understand your practice activity, patient trends and
                operational performance from one central workspace.
              </p>

              <div className="mt-6 flex flex-wrap gap-3">
                <Link
                  href={`${scope}/appointments/calendar`}
                  className="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-bold text-teal-900 transition hover:bg-teal-50"
                >
                  <Icon name="calendar" className="size-4" />
                  View appointments
                </Link>

                <Link
                  href={`${scope}/patients/directory`}
                  className="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                >
                  <Icon name="users" className="size-4" />
                  Patient directory
                </Link>
              </div>
            </div>

            <div className="hidden justify-center lg:flex">
              <svg viewBox="0 0 260 220" className="w-full max-w-[250px]" fill="none" role="img" aria-label="Analytics illustration">
                <rect x="24" y="20" width="212" height="176" rx="22" fill="white" fillOpacity=".12" stroke="white" strokeOpacity=".25" />
                <rect x="43" y="39" width="174" height="138" rx="13" fill="white" />
                <rect x="58" y="53" width="80" height="7" rx="3.5" fill="#B9EADF" />
                <rect x="58" y="69" width="47" height="6" rx="3" fill="#D9F1EB" />
                <path d="M58 143L83 120L105 130L130 94L153 106L183 76L202 86" stroke="#0F766E" strokeWidth="4" strokeLinecap="round" strokeLinejoin="round" />
                <path d="M58 143L83 120L105 130L130 94L153 106L183 76L202 86V157H58Z" fill="#99E6D4" fillOpacity=".3" />
                <circle cx="130" cy="94" r="5" fill="#0F766E" stroke="white" strokeWidth="2" />
                <circle cx="183" cy="76" r="5" fill="#0F766E" stroke="white" strokeWidth="2" />
                <circle cx="202" cy="86" r="5" fill="#0F766E" stroke="white" strokeWidth="2" />
                <circle cx="216" cy="31" r="12" fill="#A7F3D0" />
                <path d="M211 31h10M216 26v10" stroke="#0F766E" strokeWidth="2" strokeLinecap="round" />
              </svg>
            </div>
          </div>
        </section>

        {/* Period filter */}
        <section className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
          <div>
            <p className="text-xs font-bold uppercase tracking-widest text-teal-700">
              Performance insights
            </p>
            <h2 className="mt-1 text-xl font-bold text-slate-900">
              Practice performance
            </h2>
          </div>

          <div className="flex flex-wrap gap-2 rounded-xl border border-slate-200 bg-white p-1.5">
            {periods.map((item) => (
              <button
                key={item}
                type="button"
                onClick={() => setPeriod(item)}
                className={`rounded-lg px-3 py-2 text-xs font-semibold transition ${
                  period === item
                    ? "bg-teal-700 text-white shadow-sm"
                    : "text-slate-500 hover:bg-slate-50 hover:text-slate-800"
                }`}
              >
                {item}
              </button>
            ))}
          </div>
        </section>

        {/* Metrics */}
        <section className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <MetricCard
            title="Total patients"
            description="Registered patient profiles"
            icon="users"
            color="bg-teal-50 text-teal-700"
          />
          <MetricCard
            title="Appointments"
            description={`Appointment activity · ${period}`}
            icon="calendar"
            color="bg-blue-50 text-blue-700"
          />
          <MetricCard
            title="Completed visits"
            description="Completed consultations"
            icon="activity"
            color="bg-violet-50 text-violet-700"
          />
          <MetricCard
            title="Pending appointments"
            description="Awaiting confirmation"
            icon="clock"
            color="bg-amber-50 text-amber-700"
          />
        </section>

        {/* Main charts */}
        <section className="grid gap-6 xl:grid-cols-[1.65fr_1fr]">
          <AnalyticsPanel
            title="Appointment trends"
            subtitle={`Appointment activity over ${period}`}
          >
            <div className="relative">
              <ChartGrid />
              <div className="absolute inset-0 flex items-center justify-center">
                <div className="rounded-xl border border-slate-200 bg-white/95 px-5 py-4 text-center shadow-sm">
                  <Icon name="chart" className="mx-auto size-6 text-teal-600" />
                  <p className="mt-2 text-sm font-semibold text-slate-700">
                    Waiting for appointment data
                  </p>
                  <p className="mt-1 text-xs text-slate-400">
                    Selected period: {period}
                  </p>
                </div>
              </div>
            </div>
            <div className="mt-3 flex justify-between text-[10px] text-slate-400">
              <span>Start of period</span>
              <span>End of period</span>
            </div>
          </AnalyticsPanel>

          <AnalyticsPanel
            title="Appointment status"
            subtitle="Distribution by appointment status"
          >
            <div className="flex flex-col items-center">
              <DonutIllustration />
              <div className="mt-5 grid w-full grid-cols-2 gap-3">
                {[
                  ["Completed", "bg-teal-500"],
                  ["Pending", "bg-violet-400"],
                  ["Cancelled", "bg-rose-400"],
                  ["No-show", "bg-amber-400"],
                ].map(([label, color]) => (
                  <div key={label} className="flex items-center gap-2 text-xs text-slate-500">
                    <span className={`size-2.5 rounded-full ${color}`} />
                    {label}
                  </div>
                ))}
              </div>
            </div>
          </AnalyticsPanel>
        </section>

        {/* Patient and operational analytics */}
        <section className="grid gap-6 lg:grid-cols-2">
          <AnalyticsPanel
            title="Patient growth"
            subtitle="New patient registration trends"
          >
            <div className="flex min-h-[245px] flex-col items-center justify-center rounded-xl bg-gradient-to-br from-teal-50/70 to-white p-5">
              <svg viewBox="0 0 220 130" className="h-32 w-52" fill="none" role="img" aria-label="Patient growth illustration">
                <rect x="15" y="13" width="190" height="105" rx="14" fill="white" stroke="#D5EEE7" />
                <path d="M32 91H188M32 66H188M32 41H188" stroke="#E2E8F0" strokeDasharray="4 5" />
                <path d="M40 81L68 72L95 78L122 49L149 59L180 30" stroke="#0F766E" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
                <path d="M40 81L68 72L95 78L122 49L149 59L180 30V105H40Z" fill="#99E6D4" fillOpacity=".22" />
                <circle cx="122" cy="49" r="4" fill="#0F766E" />
                <circle cx="180" cy="30" r="4" fill="#0F766E" />
              </svg>
              <EmptyChartMessage label="Patient data not available" />
            </div>
          </AnalyticsPanel>

          <AnalyticsPanel
            title="Practice performance"
            subtitle="Operational activity and utilization"
          >
            <div className="space-y-4">
              {[
                { title: "Consultation activity", icon: "activity" as const },
                { title: "Appointment utilization", icon: "calendar" as const },
                { title: "Patient registrations", icon: "users" as const },
                { title: "Diagnostic activity", icon: "file" as const },
              ].map((item) => (
                <div
                  key={item.title}
                  className="flex items-center justify-between rounded-xl border border-slate-100 p-4"
                >
                  <div className="flex items-center gap-3">
                    <div className="flex size-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                      <Icon name={item.icon} />
                    </div>
                    <span className="text-sm font-semibold text-slate-700">
                      {item.title}
                    </span>
                  </div>
                  <span className="text-xs text-slate-400">—</span>
                </div>
              ))}
            </div>
          </AnalyticsPanel>
        </section>

        {/* Reports */}
        <section className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div className="flex items-center gap-4">
              <div className="flex size-12 items-center justify-center rounded-2xl bg-violet-50 text-violet-700">
                <Icon name="file" className="size-6" />
              </div>
              <div>
                <h2 className="text-base font-bold text-slate-900">
                  Analytics reports
                </h2>
                <p className="mt-1 text-xs text-slate-500">
                  Practice reports and performance summaries.
                </p>
              </div>
            </div>
            <Link
              href={`${scope}/documents`}
              className="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-800"
            >
              <Icon name="file" className="size-4" />
              View documents
              <Icon name="arrow" className="size-3" />
            </Link>
          </div>
        </section>

        <footer className="border-t border-slate-200 py-5 text-xs text-slate-400">
          SwasthoLink Provider · Analytics workspace
        </footer>
      </div>
    </main>
  )
}
