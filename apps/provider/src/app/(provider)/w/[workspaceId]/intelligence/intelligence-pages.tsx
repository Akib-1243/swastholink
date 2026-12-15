"use client"
import Link from "next/link"
import { useParams } from "next/navigation"
import { useState, type ReactNode } from "react"
type IconName =
  | "brain"
  | "activity"
  | "file"
  | "users"
  | "shield"
  | "chart"
  | "arrow"
  | "search"
  | "calendar"
  | "plus"
  | "clock"
  | "heart"
  | "alert"
  | "stethoscope"

function Icon({ name, size = 20 }: { name: IconName; size?: number }) {
  const paths: Record<IconName, ReactNode> = {
    brain: (
      <>
        <path d="M12 4a3 3 0 0 0-5.8 1.1A3.5 3.5 0 0 0 4 11a3.5 3.5 0 0 0 2 5.8A3 3 0 0 0 12 19" />
        <path d="M12 4a3 3 0 0 1 5.8 1.1A3.5 3.5 0 0 1 20 11a3.5 3.5 0 0 1-2 5.8A3 3 0 0 1 12 19" />
        <path d="M12 4v16M8 9c2 0 4 1 4 3m4-3c-2 0-4 1-4 3M8 15c2 0 4-1 4-3m4 3c-2 0-4-1-4-3" />
      </>
    ),
    activity: (
      <>
        <path d="M3 12h4l3-8 4 16 3-8h4" />
      </>
    ),
    file: (
      <>
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
        <path d="M14 2v6h6M8 13h8M8 17h8" />
      </>
    ),
    users: (
      <>
        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
        <circle cx="10" cy="7" r="4" />
        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
      </>
    ),
    shield: (
      <>
        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
        <path d="m9 12 2 2 4-4" />
      </>
    ),
    chart: (
      <>
        <path d="M3 3v18h18" />
        <path d="m7 14 4-4 4 3 6-7" />
      </>
    ),
    arrow: <path d="M5 12h14m-7-7 7 7-7 7" />,
    search: (
      <>
        <circle cx="11" cy="11" r="7" />
        <path d="m20 20-4-4" />
      </>
    ),
    calendar: (
      <>
        <rect x="3" y="4" width="18" height="17" rx="2" />
        <path d="M16 2v4M8 2v4M3 10h18" />
      </>
    ),
    plus: <path d="M12 5v14m-7-7h14" />,
    clock: (
      <>
        <circle cx="12" cy="12" r="9" />
        <path d="M12 7v5l3 2" />
      </>
    ),
    heart: (
      <>
        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z" />
      </>
    ),
    alert: (
      <>
        <path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0z" />
        <path d="M12 9v4m0 4h.01" />
      </>
    ),
    stethoscope: (
      <>
        <path d="M6 3v5a4 4 0 0 0 8 0V3M4 3h4m4 0h4" />
        <path d="M10 12v2a6 6 0 0 0 12 0v-1" />
        <circle cx="22" cy="11" r="2" />
      </>
    ),
  }

  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.7"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      {paths[name]}
    </svg>
  )
}

function SectionTitle({
  eyebrow,
  title,
  description,
}: {
  eyebrow: string
  title: string
  description: string
}) {
  return (
    <div>
      <p className="text-xs font-bold tracking-[0.18em] text-indigo-600 uppercase">
        {eyebrow}
      </p>
      <h2 className="mt-1 text-xl font-bold tracking-tight text-slate-900">
        {title}
      </h2>
      <p className="mt-1 text-sm text-slate-500">{description}</p>
    </div>
  )
}

function EmptyPanel({
  icon,
  title,
  description,
}: {
  icon: IconName
  title: string
  description: string
}) {
  return (
    <div className="flex min-h-[190px] flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-8 text-center">
      <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-indigo-500 shadow-sm ring-1 ring-slate-100">
        <Icon name={icon} size={23} />
      </div>
      <h3 className="mt-4 text-sm font-bold text-slate-800">{title}</h3>
      <p className="mt-1 max-w-sm text-xs leading-5 text-slate-500">
        {description}
      </p>
    </div>
  )
}

export function IntelligenceOverviewPage() {
  const { workspaceId } = useParams<{ workspaceId: string }>()
  const base = `/w/${workspaceId}/intelligence`
  const workspace = `${base}/clinical-summary`

  const modules = [
    {
      title: "Clinical Summary",
      description:
        "A structured overview of clinical information and patient health records.",
      icon: "heart" as const,
      href: workspace,
      color: "bg-violet-50 text-violet-600",
      label: "Clinical insights",
    },
    {
      title: "Clinical Trends",
      description:
        "Explore observations and changes across recorded clinical measurements.",
      icon: "chart" as const,
      href: workspace,
      color: "bg-sky-50 text-sky-600",
      label: "Trend analysis",
    },
    {
      title: "Risk Overview",
      description:
        "Review documented risk indicators and relevant clinical alerts.",
      icon: "shield" as const,
      href: workspace,
      color: "bg-emerald-50 text-emerald-600",
      label: "Risk monitoring",
    },
    {
      title: "Encounter Insights",
      description:
        "Review encounter history and clinical documentation in one place.",
      icon: "stethoscope" as const,
      href: workspace,
      color: "bg-amber-50 text-amber-600",
      label: "Care insights",
    },
  ]

  return (
    <div className="min-h-screen bg-[#f6f8fc] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-7">
        <div className="relative overflow-hidden rounded-[28px] bg-[#101b3c] p-6 text-white shadow-xl shadow-indigo-950/10 sm:p-9">
          <div className="pointer-events-none absolute -top-24 -right-16 h-80 w-80 rounded-full border border-white/10" />
          <div className="pointer-events-none absolute -top-12 -right-4 h-56 w-56 rounded-full border border-white/10" />
          <div className="pointer-events-none absolute right-[22%] bottom-[-100px] h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl" />

          <div className="relative grid items-center gap-8 lg:grid-cols-[1.3fr_0.7fr]">
            <div>
              <div className="inline-flex items-center gap-2 rounded-full border border-indigo-300/20 bg-indigo-300/10 px-3 py-1.5 text-xs font-semibold text-indigo-100">
                <Icon name="brain" size={15} />
                Provider Intelligence
              </div>
              <h1 className="mt-5 max-w-xl text-3xl font-bold tracking-tight sm:text-4xl">
                Clinical intelligence,
                <span className="block text-indigo-300">made clearer.</span>
              </h1>
              <p className="mt-4 max-w-xl text-sm leading-6 text-slate-300">
                A central workspace for reviewing clinical summaries, documented
                trends, and care insights.
              </p>
              <Link
                href={workspace}
                className="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#17244b] shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50"
              >
                Open Clinical Summary
                <Icon name="arrow" size={17} />
              </Link>
            </div>

            <div className="relative mx-auto flex h-56 w-full max-w-xs items-center justify-center">
              <div className="absolute h-48 w-48 rounded-full border border-indigo-200/20" />
              <div className="absolute h-36 w-36 rounded-full border border-indigo-200/20" />
              <div className="absolute h-24 w-24 rounded-full bg-indigo-400/10 blur-xl" />
              <svg
                viewBox="0 0 240 200"
                className="relative w-full max-w-[260px]"
                fill="none"
              >
                <path
                  d="M28 105h38l15-34 26 67 22-48 15 15h68"
                  stroke="#9EAFFF"
                  strokeWidth="3"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
                <path
                  d="M28 105h38l15-34 26 67 22-48 15 15h68"
                  stroke="#9EAFFF"
                  strokeWidth="10"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  opacity=".1"
                />
                <circle cx="28" cy="105" r="5" fill="#A5B4FC" />
                <circle cx="212" cy="105" r="5" fill="#A5B4FC" />
                <circle cx="107" cy="138" r="5" fill="#C4B5FD" />
                <circle cx="122" cy="90" r="5" fill="#67E8F9" />
                <path
                  d="M120 20v28m-14-14h28"
                  stroke="#A5B4FC"
                  strokeWidth="2"
                  strokeLinecap="round"
                  opacity=".8"
                />
                <rect
                  x="85"
                  y="145"
                  width="70"
                  height="32"
                  rx="10"
                  fill="#ffffff"
                  fillOpacity=".08"
                  stroke="#ffffff"
                  strokeOpacity=".18"
                />
                <path
                  d="M99 161h9l4-7 6 14 5-9h13"
                  stroke="#A5B4FC"
                  strokeWidth="2"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
              </svg>
            </div>
          </div>
        </div>

        <div className="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
          <SectionTitle
            eyebrow="Intelligence workspace"
            title="Explore intelligence modules"
            description="Choose a clinical intelligence area to explore."
          />
          <span className="text-xs text-slate-400">Workspace overview</span>
        </div>

        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          {modules.map((module) => (
            <Link
              key={module.title}
              href={module.href}
              className="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg hover:shadow-indigo-950/5"
            >
              <div className="flex items-center justify-between">
                <div
                  className={`flex h-11 w-11 items-center justify-center rounded-xl ${module.color}`}
                >
                  <Icon name={module.icon} size={21} />
                </div>
                <span className="text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500">
                  <Icon name="arrow" />
                </span>
              </div>
              <p className="mt-5 text-[10px] font-bold tracking-[0.15em] text-slate-400 uppercase">
                {module.label}
              </p>
              <h3 className="mt-1 text-base font-bold text-slate-900">
                {module.title}
              </h3>
              <p className="mt-2 min-h-[60px] text-xs leading-5 text-slate-500">
                {module.description}
              </p>
              <div className="mt-4 border-t border-slate-100 pt-3 text-xs font-semibold text-indigo-600">
                Explore module <span className="ml-1">→</span>
              </div>
            </Link>
          ))}
        </div>

        <div className="grid gap-5 lg:grid-cols-[1.2fr_0.8fr]">
          <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <SectionTitle
              eyebrow="Clinical intelligence"
              title="Insights overview"
              description="Clinical information will appear here when available."
            />
            <div className="mt-5">
              <EmptyPanel
                icon="chart"
                title="No clinical insights yet"
                description="Once clinical records and observations are available, this area can present meaningful summaries and trends."
              />
            </div>
          </div>

          <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <SectionTitle
              eyebrow="Quick access"
              title="Clinical workspace"
              description="Jump into commonly reviewed clinical information."
            />
            <div className="mt-5 space-y-2">
              {[
                ["Clinical Summary", "file", "/clinical-summary"],
                ["Health trends", "activity", "/clinical-summary"],
                ["Risk overview", "shield", "/clinical-summary"],
              ].map(([label, icon, path]) => (
                <Link
                  key={label}
                  href={`${base}${path}`}
                  className="flex items-center justify-between rounded-xl border border-slate-100 p-3 transition hover:border-indigo-100 hover:bg-indigo-50/50"
                >
                  <span className="flex items-center gap-3 text-sm font-semibold text-slate-700">
                    <span className="text-indigo-500">
                      <Icon name={icon as IconName} size={18} />
                    </span>
                    {label}
                  </span>
                  <Icon name="arrow" size={16} />
                </Link>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}

const summarySections = [
  { id: "overview", label: "Overview", icon: "activity" as const },
  { id: "conditions", label: "Conditions", icon: "heart" as const },
  { id: "medications", label: "Medications", icon: "plus" as const },
  { id: "allergies", label: "Allergies", icon: "alert" as const },
  { id: "observations", label: "Observations", icon: "chart" as const },
  { id: "encounters", label: "Encounters", icon: "calendar" as const },
] as const

type SummarySectionId = (typeof summarySections)[number]["id"]

export function ClinicalSummaryPage() {
  const { workspaceId } = useParams<{ workspaceId: string }>()
  const base = `/w/${workspaceId}/intelligence`
  const [activeSection, setActiveSection] =
    useState<SummarySectionId>("overview")

  const sectionContent: Record<
    SummarySectionId,
    { title: string; description: string; icon: IconName }
  > = {
    overview: {
      title: "Clinical overview",
      description: "A consolidated view of documented clinical information.",
      icon: "activity",
    },
    conditions: {
      title: "Conditions and diagnoses",
      description: "Review documented conditions and diagnosis history.",
      icon: "heart",
    },
    medications: {
      title: "Medication summary",
      description: "Review medications recorded in the clinical record.",
      icon: "plus",
    },
    allergies: {
      title: "Allergy profile",
      description: "Review documented allergies and related reactions.",
      icon: "alert",
    },
    observations: {
      title: "Clinical observations",
      description: "Review recorded vital signs and clinical measurements.",
      icon: "chart",
    },
    encounters: {
      title: "Encounter history",
      description: "Review documented clinical visits and encounters.",
      icon: "calendar",
    },
  }

  const current = sectionContent[activeSection]

  return (
    <div className="min-h-screen bg-[#f6f8fc] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-6">
        <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
          <div>
            <div className="flex items-center gap-2 text-xs font-medium text-slate-400">
              <Link href={base} className="hover:text-indigo-600">
                Intelligence
              </Link>
              <span>/</span>
              <span className="text-indigo-600">Clinical Summary</span>
            </div>
            <h1 className="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
              Clinical Summary
            </h1>
            <p className="mt-2 max-w-2xl text-sm text-slate-500">
              A structured clinical overview of conditions, medications,
              allergies, observations, and encounters.
            </p>
          </div>
          <Link
            href={base}
            className="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-indigo-200 hover:text-indigo-600"
          >
            <span>←</span> Back to Intelligence
          </Link>
        </div>

        <div className="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#17254d] via-[#202f61] to-[#394b83] p-6 text-white shadow-lg shadow-indigo-950/10 sm:p-8">
          <div className="pointer-events-none absolute -top-20 -right-10 h-64 w-64 rounded-full border border-white/10" />
          <div className="pointer-events-none absolute -top-12 -right-2 h-48 w-48 rounded-full border border-white/10" />
          <div className="relative flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div className="max-w-xl">
              <div className="flex items-center gap-2 text-xs font-semibold tracking-[0.16em] text-indigo-200 uppercase">
                <Icon name="file" size={15} />
                Clinical record intelligence
              </div>
              <h2 className="mt-3 text-2xl font-bold sm:text-3xl">
                Complete clinical picture
              </h2>
              <p className="mt-3 text-sm leading-6 text-indigo-100/80">
                Bring together clinical documentation and recorded health
                information in one organized view.
              </p>
            </div>
            <div className="flex h-28 w-28 shrink-0 items-center justify-center self-start rounded-3xl border border-white/15 bg-white/10 md:self-center">
              <svg viewBox="0 0 100 100" className="h-20 w-20" fill="none">
                <rect
                  x="19"
                  y="12"
                  width="62"
                  height="76"
                  rx="12"
                  stroke="#C7D2FE"
                  strokeWidth="2"
                />
                <path
                  d="M33 34h34M33 45h34M33 56h18"
                  stroke="#C7D2FE"
                  strokeWidth="3"
                  strokeLinecap="round"
                />
                <path
                  d="m55 69 6 6 12-14"
                  stroke="#6EE7B7"
                  strokeWidth="3"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
                <path d="M38 12v-4h24v4" stroke="#C7D2FE" strokeWidth="2" />
              </svg>
            </div>
          </div>
        </div>

        <div className="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
          {[
            {
              label: "Conditions",
              icon: "heart" as const,
              color: "text-rose-500 bg-rose-50",
            },
            {
              label: "Medications",
              icon: "plus" as const,
              color: "text-violet-500 bg-violet-50",
            },
            {
              label: "Allergies",
              icon: "alert" as const,
              color: "text-amber-600 bg-amber-50",
            },
            {
              label: "Observations",
              icon: "activity" as const,
              color: "text-sky-600 bg-sky-50",
            },
          ].map((item) => (
            <div
              key={item.label}
              className="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
            >
              <div
                className={`flex h-10 w-10 items-center justify-center rounded-xl ${item.color}`}
              >
                <Icon name={item.icon} size={19} />
              </div>
              <div>
                <p className="text-sm font-bold text-slate-800">{item.label}</p>
                <p className="text-xs text-slate-400">No summary available</p>
              </div>
            </div>
          ))}
        </div>

        <div className="grid items-start gap-5 lg:grid-cols-[245px_1fr]">
          <aside className="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
            <p className="px-3 py-3 text-[10px] font-bold tracking-[0.16em] text-slate-400 uppercase">
              Summary sections
            </p>
            <nav className="space-y-1">
              {summarySections.map((section) => (
                <button
                  key={section.id}
                  type="button"
                  onClick={() => setActiveSection(section.id)}
                  className={`flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-semibold transition ${
                    activeSection === section.id
                      ? "bg-indigo-50 text-indigo-700"
                      : "text-slate-500 hover:bg-slate-50 hover:text-slate-800"
                  }`}
                >
                  <Icon name={section.icon} size={18} />
                  {section.label}
                  {activeSection === section.id && (
                    <span className="ml-auto h-1.5 w-1.5 rounded-full bg-indigo-600" />
                  )}
                </button>
              ))}
            </nav>
          </aside>

          <div className="space-y-5">
            <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
              <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                  <p className="text-[10px] font-bold tracking-[0.16em] text-indigo-600 uppercase">
                    Clinical record
                  </p>
                  <h2 className="mt-1 text-lg font-bold text-slate-900">
                    {current.title}
                  </h2>
                  <p className="mt-1 text-xs text-slate-500">
                    {current.description}
                  </p>
                </div>
                <span className="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-[11px] font-semibold text-slate-500">
                  <span className="h-1.5 w-1.5 rounded-full bg-slate-400" />
                  Awaiting records
                </span>
              </div>
              <div className="mt-5">
                <EmptyPanel
                  icon={current.icon}
                  title={`No ${current.title.toLowerCase()} available`}
                  description="There are currently no records to display in this section. Clinical information will be shown here when it is available."
                />
              </div>
            </div>

            <div className="grid gap-5 md:grid-cols-2">
              <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div className="flex items-center gap-2">
                  <div className="rounded-lg bg-sky-50 p-2 text-sky-600">
                    <Icon name="chart" size={18} />
                  </div>
                  <h3 className="text-sm font-bold text-slate-800">
                    Observation trends
                  </h3>
                </div>
                <div className="mt-4">
                  <EmptyPanel
                    icon="activity"
                    title="No trend data"
                    description="Recorded observations will appear here as a visual trend."
                  />
                </div>
              </div>

              <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div className="flex items-center gap-2">
                  <div className="rounded-lg bg-violet-50 p-2 text-violet-600">
                    <Icon name="clock" size={18} />
                  </div>
                  <h3 className="text-sm font-bold text-slate-800">
                    Recent clinical activity
                  </h3>
                </div>
                <div className="mt-4">
                  <EmptyPanel
                    icon="calendar"
                    title="No recent activity"
                    description="Clinical encounters and updates will appear here when recorded."
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
