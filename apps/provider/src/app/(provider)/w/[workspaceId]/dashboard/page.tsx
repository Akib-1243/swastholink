"use client"
import { Read, useScope, moment, type Page } from "@/features/workspace/care"
import type { RecordInfo } from "@/features/workspace/records"

import Link from "next/link"
import type { ReactNode } from "react"

type IconName =
  | "users"
  | "calendar"
  | "clock"
  | "activity"
  | "plus"
  | "file"
  | "chart"
  | "arrow"
  | "hospital"
  | "check"
  | "settings"
  | "search"

const iconPaths: Record<IconName, ReactNode> = {
  users: (
    <>
      <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
      <circle cx="10" cy="7" r="4" />
      <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
    </>
  ),
  calendar: (
    <>
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M16 3v4M8 3v4M3 11h18" />
    </>
  ),
  clock: (
    <>
      <circle cx="12" cy="12" r="9" />
      <path d="M12 7v5l3 2" />
    </>
  ),
  activity: <path d="M3 12h4l3-8 4 16 3-8h4" />,
  plus: <path d="M12 5v14M5 12h14" />,
  file: (
    <>
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
      <path d="M14 2v6h6M8 13h8M8 17h8" />
    </>
  ),
  chart: (
    <>
      <path d="M3 3v18h18" />
      <path d="m7 14 4-4 4 3 5-7" />
    </>
  ),
  arrow: <path d="M7 17 17 7M7 7h10v10" />,
  hospital: (
    <>
      <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16" />
      <path d="M9 7h6M12 4v6M9 14h.01M15 14h.01M9 18h.01M15 18h.01" />
    </>
  ),
  check: <path d="m5 12 4 4L19 6" />,
  settings: (
    <>
      <circle cx="12" cy="12" r="3" />
      <path d="M19 13.5a7 7 0 0 0 0-3l2-1.5-2-3.5-2.3.8a8 8 0 0 0-2.5-1.4L14 2h-4l-.4 2.9a8 8 0 0 0-2.5 1.4L5 5.5 3 9l2 1.5a7 7 0 0 0 0 3L3 15l2 3.5 2.3-.8a8 8 0 0 0 2.5 1.4L10 22h4l.4-2.9a8 8 0 0 0 2.5-1.4l2.3.8 2-3.5z" />
    </>
  ),
  search: (
    <>
      <circle cx="10.5" cy="10.5" r="6.5" />
      <path d="m16 16 5 5" />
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
      {iconPaths[name]}
    </svg>
  )
}

function HeroIllustration() {
  return (
    <svg
      viewBox="0 0 420 300"
      className="w-full max-w-[390px]"
      fill="none"
      role="img"
      aria-label="Healthcare dashboard illustration"
    >
      <circle cx="218" cy="147" r="120" fill="#FFFFFF" fillOpacity=".06" />
      <circle
        cx="218"
        cy="147"
        r="91"
        stroke="#A7F3D0"
        strokeOpacity=".35"
        strokeDasharray="5 8"
      />
      <circle cx="218" cy="147" r="68" stroke="#FFFFFF" strokeOpacity=".2" />

      <rect x="105" y="55" width="190" height="185" rx="23" fill="#FFFFFF" />
      <rect x="123" y="75" width="154" height="14" rx="7" fill="#D8F5ED" />
      <rect x="123" y="105" width="69" height="100" rx="13" fill="#E9F8F4" />
      <circle cx="157" cy="139" r="19" fill="#A7E7D8" />
      <path
        d="M129 190C132 168 141 158 157 158C173 158 182 168 185 190"
        fill="#0F766E"
      />
      <rect x="205" y="111" width="57" height="8" rx="4" fill="#B6E7DA" />
      <rect x="205" y="129" width="42" height="7" rx="3.5" fill="#D5EEE7" />
      <rect x="205" y="147" width="53" height="7" rx="3.5" fill="#D5EEE7" />
      <rect x="205" y="175" width="57" height="30" rx="8" fill="#D9F5EE" />
      <path
        d="M217 190h9l5-8 7 15 5-7h8"
        stroke="#0F766E"
        strokeWidth="2.5"
        strokeLinecap="round"
        strokeLinejoin="round"
      />

      <rect x="32" y="113" width="78" height="67" rx="15" fill="#D7F8ED" />
      <circle cx="71" cy="143" r="16" fill="#0F766E" />
      <path
        d="M71 134v18M62 143h18"
        stroke="white"
        strokeWidth="3"
        strokeLinecap="round"
      />

      <rect x="286" y="65" width="91" height="67" rx="15" fill="#FFFFFF" />
      <circle cx="310" cy="88" r="10" fill="#B6EEE0" />
      <path
        d="M305 88l4 4 7-8"
        stroke="#0F766E"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      <rect x="328" y="83" width="34" height="6" rx="3" fill="#C5EDE3" />
      <rect x="305" y="108" width="57" height="6" rx="3" fill="#E0F3EE" />

      <rect x="290" y="187" width="82" height="63" rx="15" fill="#C9F3E7" />
      <path
        d="M306 220h12l6-17 8 28 6-11h17"
        stroke="#0F766E"
        strokeWidth="3"
        strokeLinecap="round"
        strokeLinejoin="round"
      />

      <circle cx="94" cy="49" r="7" fill="#A7F3D0" />
      <circle cx="343" cy="163" r="6" fill="#A7F3D0" />
      <path
        d="M43 220l9 9 17-19"
        stroke="#A7F3D0"
        strokeWidth="4"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
    </svg>
  )
}

function StatCard({
  value,
  title,
  icon,
  description,
  accent,
}: {
  value: number | null
  title: string
  icon: IconName
  description: string
  accent: string
}) {
  return (
    <div className="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:shadow-lg">
      <div className="flex items-center justify-between gap-3">
        <p className="text-sm font-medium text-slate-500">{title}</p>
        <div
          className={`flex size-11 items-center justify-center rounded-2xl ${accent}`}
        >
          <Icon name={icon} className="size-5" />
        </div>
      </div>
      <div className="mt-5 flex items-end justify-between">
        <p className="text-3xl font-bold tracking-tight text-slate-900">
          {value ?? "Unavailable"}
        </p>
      </div>
      <p className="mt-2 text-xs text-slate-400">{description}</p>
    </div>
  )
}

function SectionHeading({
  title,
  subtitle,
  action,
}: {
  title: string
  subtitle: string
  action?: ReactNode
}) {
  return (
    <div className="mb-5 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 className="text-base font-bold tracking-tight text-slate-900">
          {title}
        </h2>
        <p className="mt-1 text-sm text-slate-500">{subtitle}</p>
      </div>
      {action}
    </div>
  )
}

function CalendarIllustration() {
  return (
    <svg
      viewBox="0 0 220 160"
      className="mx-auto h-36 w-48"
      fill="none"
      role="img"
      aria-label="Empty calendar illustration"
    >
      <rect
        x="35"
        y="22"
        width="150"
        height="119"
        rx="17"
        fill="#F0FDFA"
        stroke="#B8E9DC"
        strokeWidth="2"
      />
      <path d="M35 55h150" stroke="#A7DED1" strokeWidth="2" />
      <path
        d="M75 15v19M145 15v19"
        stroke="#0F766E"
        strokeWidth="5"
        strokeLinecap="round"
      />
      <rect x="52" y="70" width="23" height="20" rx="5" fill="#C7F0E5" />
      <rect x="83" y="70" width="23" height="20" rx="5" fill="#C7F0E5" />
      <rect x="114" y="70" width="23" height="20" rx="5" fill="#0F766E" />
      <rect x="145" y="70" width="23" height="20" rx="5" fill="#C7F0E5" />
      <rect x="52" y="99" width="23" height="20" rx="5" fill="#C7F0E5" />
      <rect x="83" y="99" width="23" height="20" rx="5" fill="#C7F0E5" />
      <rect x="114" y="99" width="23" height="20" rx="5" fill="#C7F0E5" />
      <circle cx="125" cy="80" r="3" fill="white" />
      <path
        d="M17 117l10 10 18-22"
        stroke="#5AC6A9"
        strokeWidth="4"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      <circle cx="194" cy="37" r="9" fill="#99E4D3" />
    </svg>
  )
}

function ActivityIllustration() {
  return (
    <svg
      viewBox="0 0 220 160"
      className="mx-auto h-36 w-48"
      fill="none"
      role="img"
      aria-label="Activity illustration"
    >
      <rect
        x="35"
        y="18"
        width="150"
        height="124"
        rx="17"
        fill="#F5F3FF"
        stroke="#DDD6FE"
        strokeWidth="2"
      />
      <path
        d="M57 51h106M57 77h106M57 103h106"
        stroke="#E2E0F0"
        strokeWidth="2"
        strokeDasharray="4 5"
      />
      <circle cx="69" cy="51" r="8" fill="#A78BFA" />
      <circle cx="69" cy="77" r="8" fill="#C4B5FD" />
      <circle cx="69" cy="103" r="8" fill="#C4B5FD" />
      <path
        d="M91 51h49M91 77h35M91 103h56"
        stroke="#9F93CC"
        strokeWidth="5"
        strokeLinecap="round"
      />
      <circle cx="174" cy="28" r="9" fill="#C4B5FD" />
      <path
        d="M169 28l4 4 7-8"
        stroke="#6D55B4"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
    </svg>
  )
}

function EmptyPanel({
  title,
  description,
  illustration,
}: {
  title: string
  description: string
  illustration: ReactNode
}) {
  return (
    <div className="flex min-h-[250px] flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-5 py-7 text-center">
      {illustration}
      <h3 className="mt-3 text-sm font-bold text-slate-800">{title}</h3>
      <p className="mt-2 max-w-sm text-xs leading-5 text-slate-500">
        {description}
      </p>
    </div>
  )
}

export default function DashboardPage() {
  const { workspaceId } = useScope()
  const scope = `/w/${encodeURIComponent(workspaceId)}`

  const quickActions = [
    {
      title: "Patients",
      description: "Open patient directory",
      icon: "users" as const,
      href: `${scope}/patients/directory`,
      color: "bg-teal-50 text-teal-700",
    },
    {
      title: "Appointments",
      description: "Manage your schedule",
      icon: "calendar" as const,
      href: `${scope}/appointments/calendar`,
      color: "bg-blue-50 text-blue-700",
    },
    {
      title: "Clinical records",
      description: "Manage clinical encounters",
      icon: "activity" as const,
      href: `${scope}/clinical/encounters`,
      color: "bg-violet-50 text-violet-700",
    },
    {
      title: "Documents",
      description: "Access your documents",
      icon: "file" as const,
      href: `${scope}/documents`,
      color: "bg-amber-50 text-amber-700",
    },
  ]

  return (
    <main className="min-h-screen bg-[#f5f8fa]">
      <div className="mx-auto max-w-[1600px] space-y-7 p-4 sm:p-6 lg:p-8">
        {/* Premium hero */}
        <section className="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#073B40] via-[#075E60] to-[#087E75] px-6 py-8 text-white shadow-lg sm:px-9 sm:py-10">
          <div className="pointer-events-none absolute -top-28 -right-20 size-96 rounded-full border border-white/10" />
          <div className="pointer-events-none absolute -top-16 -right-8 size-72 rounded-full border border-white/10" />

          <div className="relative z-10 grid items-center gap-7 lg:grid-cols-[1fr_390px]">
            <div>
              <div className="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[11px] font-bold tracking-[0.16em] text-teal-100">
                <span className="size-2 rounded-full bg-emerald-300" />
                PROVIDER WORKSPACE
              </div>

              <h1 className="mt-5 max-w-2xl text-3xl font-bold tracking-tight sm:text-4xl lg:text-[42px]">
                Welcome to your dashboard
              </h1>

              <p className="mt-3 max-w-lg text-sm leading-7 text-teal-50/80">
                Your healthcare practice, connected in one place. Manage patient
                care, appointments and everyday operations.
              </p>

              <div className="mt-7 flex flex-wrap gap-3">
                <Link
                  href={`${scope}/appointments/calendar`}
                  className="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-teal-900 shadow-sm transition hover:bg-teal-50"
                >
                  <Icon name="plus" className="size-4" />
                  New appointment
                </Link>

                <Link
                  href={`${scope}/patients/directory`}
                  className="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                >
                  <Icon name="users" className="size-4" />
                  Patient directory
                </Link>
              </div>
            </div>

            <div className="hidden items-center justify-center lg:flex">
              <HeroIllustration />
            </div>
          </div>

          <div className="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-teal-300/0 via-teal-200/50 to-teal-300/0" />
        </section>

        <Read<{
          patients: number
          today: number | null
          pending: number | null
          completed: number
        }>
          path="dashboards/workspace"
          query={{ workspaceId }}
        >
          {(stats) => (
            <>
              <section>
                <div className="mb-4 flex items-center justify-between">
                  <div>
                    <p className="text-xs font-bold tracking-[0.15em] text-teal-700 uppercase">
                      At a glance
                    </p>
                    <h2 className="mt-1 text-lg font-bold text-slate-900">
                      Practice overview
                    </h2>
                  </div>
                  <span className="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-medium text-slate-400">
                    Workspace metrics
                  </span>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                  <StatCard
                    value={stats.patients}
                    title="Total patients"
                    icon="users"
                    description="Connected or sharing patients"
                    accent="bg-teal-50 text-teal-700"
                  />
                  <StatCard
                    value={stats.today}
                    title="Today's appointments"
                    icon="calendar"
                    description="Your visits today in Dhaka"
                    accent="bg-blue-50 text-blue-700"
                  />
                  <StatCard
                    value={stats.pending}
                    title="Pending appointments"
                    icon="clock"
                    description="Your upcoming requests"
                    accent="bg-violet-50 text-violet-700"
                  />
                  <StatCard
                    value={stats.completed}
                    title="Completed visits"
                    icon="activity"
                    description="Visible completed encounters"
                    accent="bg-emerald-50 text-emerald-700"
                  />
                </div>
              </section>

              {/* Main workspace */}
              <section className="grid gap-6 xl:grid-cols-[1.55fr_1fr]">
                <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                  <SectionHeading
                    title="Today's appointments"
                    subtitle="Your daily patient schedule"
                    action={
                      <Link
                        href={`${scope}/appointments/calendar`}
                        className="inline-flex items-center gap-1.5 text-sm font-bold text-teal-700 hover:text-teal-900"
                      >
                        View calendar
                        <Icon name="arrow" className="size-4" />
                      </Link>
                    }
                  />

                  <Read<Page<{ id: string; startsAt: string; status: string }>>
                    path="appointments"
                    query={{
                      workspaceId,
                      day: new Date().toLocaleDateString("sv-SE", {
                        timeZone: "Asia/Dhaka",
                      }),
                      perPage: 5,
                    }}
                  >
                    {(page) =>
                      page.data.length ? (
                        page.data.map((a) => (
                          <Link
                            className="block py-2 text-teal-700"
                            key={a.id}
                            href={scope + "/appointments/" + a.id}
                          >
                            {moment(a.startsAt)} · {a.status}
                          </Link>
                        ))
                      ) : (
                        <EmptyPanel
                          title="No visits today"
                          description="Select another day in the calendar."
                          illustration={<CalendarIllustration />}
                        />
                      )
                    }
                  </Read>
                </div>

                <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                  <SectionHeading
                    title="Recent activity"
                    subtitle="Updates from your workspace"
                  />

                  <Read<Page<RecordInfo & { id: string }>>
                    path="patient-records"
                    query={{ workspaceId, perPage: 5 }}
                  >
                    {(page) =>
                      page.data.length ? (
                        page.data.map((r) => (
                          <Link
                            className="block py-2 text-teal-700"
                            key={r.id}
                            href={
                              scope + "/patients/" + r.patientId + "/timeline"
                            }
                          >
                            {r.recordKind.replaceAll("_", " ")} ·{" "}
                            {moment(r.eventAt)}
                          </Link>
                        ))
                      ) : (
                        <EmptyPanel
                          title="No recent records"
                          description="Shared clinical records will appear here."
                          illustration={<ActivityIllustration />}
                        />
                      )
                    }
                  </Read>
                </div>
              </section>

              {/* Analytics and shortcuts */}
              <section className="grid gap-6 lg:grid-cols-2">
                <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                  <SectionHeading
                    title="Practice analytics"
                    subtitle="Workspace performance overview"
                  />

                  <div className="flex min-h-[250px] flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-teal-50/70 to-white px-4 py-5">
                    {Object.entries({
                      Patients: stats.patients,
                      "My appointments today": stats.today,
                      "My pending visits": stats.pending,
                      "Completed encounters": stats.completed,
                    }).map(
                      ([label, count]) =>
                        count !== null && (
                          <div className="w-full py-2 text-sm" key={label}>
                            {label} · {count}
                            <div
                              className="mt-1 h-2 rounded-full bg-teal-600"
                              style={{
                                width:
                                  String(
                                    (count * 100) /
                                      Math.max(
                                        1,
                                        stats.patients,
                                        stats.completed,
                                        stats.today ?? 0,
                                        stats.pending ?? 0
                                      )
                                  ) + "%",
                              }}
                            />
                          </div>
                        )
                    )}
                  </div>
                </div>

                <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                  <SectionHeading
                    title="Quick actions"
                    subtitle="Shortcuts to your daily work"
                  />

                  <div className="grid grid-cols-2 gap-3">
                    {quickActions.map((action) => (
                      <Link
                        key={action.title}
                        href={action.href}
                        className="group rounded-2xl border border-slate-200 p-4 transition duration-200 hover:-translate-y-0.5 hover:border-teal-300 hover:bg-teal-50/40 hover:shadow-sm"
                      >
                        <div
                          className={`mb-4 flex size-11 items-center justify-center rounded-xl ${action.color}`}
                        >
                          <Icon name={action.icon} className="size-5" />
                        </div>

                        <p className="text-sm font-bold text-slate-800">
                          {action.title}
                        </p>

                        <p className="mt-1 text-xs leading-5 text-slate-500">
                          {action.description}
                        </p>

                        <div className="mt-4 flex items-center gap-1 text-xs font-bold text-teal-700">
                          Open module
                          <Icon
                            name="arrow"
                            className="size-3 transition group-hover:translate-x-1"
                          />
                        </div>
                      </Link>
                    ))}
                  </div>
                </div>
              </section>
            </>
          )}
        </Read>
        <footer className="flex flex-col justify-between gap-2 border-t border-slate-200 py-5 text-xs text-slate-400 sm:flex-row">
          <span className="font-semibold text-slate-500">
            SwasthoLink Provider
          </span>
          <span>Workspace: {workspaceId}</span>
        </footer>
      </div>
    </main>
  )
}
