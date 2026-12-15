
"use client"

import { useState, type ReactNode } from "react"
import Link from "next/link"
import { useParams } from "next/navigation"

type IconName =
  | "building"
  | "badge"
  | "clock"
  | "arrow"
  | "plus"
  | "search"
  | "file"
  | "check"
  | "calendar"
  | "pin"
  | "mail"
  | "phone"
  | "globe"
  | "edit"
  | "upload"
  | "shield"

function Icon({
  name,
  size = 20,
}: {
  name: IconName
  size?: number
}) {
  const paths: Record<IconName, ReactNode> = {
    building: <><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M9 21v-4h6v4M8 7h2m4 0h2M8 11h2m4 0h2" /></>,
    badge: <><circle cx="12" cy="8" r="5" /><path d="m8.5 12-1 9 4.5-2 4.5 2-1-9" /></>,
    clock: <><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></>,
    arrow: <><path d="M5 12h14m-6-6 6 6-6 6" /></>,
    plus: <path d="M12 5v14m-7-7h14" />,
    search: <><circle cx="10.5" cy="10.5" r="6.5" /><path d="m16 16 5 5" /></>,
    file: <><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z" /><path d="M13 2v7h7M8 13h8m-8 4h8" /></>,
    check: <path d="m5 12 4 4L19 6" />,
    calendar: <><rect x="3" y="4" width="18" height="17" rx="2" /><path d="M16 2v4M8 2v4M3 10h18" /></>,
    pin: <><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" /></>,
    mail: <><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" /></>,
    phone: <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 1.8L7.5 9.8a16 16 0 0 0 6 6l1.5-1.5a2 2 0 0 1 1.8-.6l2.8.5a2 2 0 0 1 1.7 2.7Z" />,
    globe: <><circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18" /></>,
    edit: <><path d="m15 5 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15z" /></>,
    upload: <><path d="M12 16V4m-5 5 5-5 5 5" /><path d="M4 16v4h16v-4" /></>,
    shield: <><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" /><path d="m9 12 2 2 4-4" /></>,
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

function usePracticeBase() {
  const params = useParams<{ workspaceId: string }>()
  return `/w/${encodeURIComponent(params.workspaceId)}/practice`
}

function PageHeader({
  eyebrow,
  title,
  description,
  icon,
}: {
  eyebrow: string
  title: string
  description: string
  icon: IconName
}) {
  return (
    <div className="mb-8">
      <div className="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">
        <Icon name={icon} size={15} />
        {eyebrow}
      </div>
      <h1 className="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">
        {title}
      </h1>
      <p className="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
        {description}
      </p>
    </div>
  )
}

function PracticeTabs() {
  const base = usePracticeBase()
  const links = [
    { label: "Practice profile", href: `${base}/profile`, icon: "building" as const },
    { label: "Credentials", href: `${base}/credentials`, icon: "badge" as const },
    { label: "Schedule", href: `${base}/schedule`, icon: "clock" as const },
  ]

  return (
    <nav className="mb-8 flex flex-wrap gap-2 border-b border-slate-200 pb-4">
      {links.map((link) => (
        <Link
          key={link.href}
          href={link.href}
          className="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-950"
        >
          <Icon name={link.icon} size={17} />
          {link.label}
        </Link>
      ))}
    </nav>
  )
}

/* ─────────────────────────────────────────────
   PRACTICE PROFILE
───────────────────────────────────────────── */

export function PracticeProfilePage() {
  const [practiceName, setPracticeName] = useState("")
  const [email, setEmail] = useState("")
  const [phone, setPhone] = useState("")
  const [website, setWebsite] = useState("")
  const [address, setAddress] = useState("")
  const [description, setDescription] = useState("")

  return (
    <div className="mx-auto max-w-7xl px-5 py-8 sm:px-8">
      <PageHeader
        eyebrow="Practice management / Identity"
        title="Practice profile"
        description="Shape how your practice is identified across your healthcare workspace."
        icon="building"
      />
      <PracticeTabs />

      <div className="grid gap-7 lg:grid-cols-[minmax(0,1fr)_340px]">
        <section className="space-y-6">
          <div className="overflow-hidden rounded-3xl border border-slate-200 bg-white">
            <div className="relative flex min-h-48 items-end overflow-hidden bg-[#142d42] p-7 sm:p-9">
              <div className="absolute -right-8 -top-24 h-72 w-72 rounded-full border border-white/10" />
              <div className="absolute -right-1 top-0 h-52 w-52 rounded-full border border-white/10" />
              <div className="absolute right-20 top-10 h-24 w-24 rounded-full bg-cyan-300/10 blur-2xl" />
              <div className="relative flex items-center gap-5">
                <div className="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-cyan-100">
                  <Icon name="building" size={30} />
                </div>
                <div>
                  <p className="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">
                    Practice identity
                  </p>
                  <h2 className="mt-2 text-2xl font-semibold text-white">
                    Your practice
                  </h2>
                  <p className="mt-1 text-sm text-slate-300">
                    Add your organization details below
                  </p>
                </div>
              </div>
            </div>

            <div className="space-y-6 p-6 sm:p-8">
              <div>
                <h3 className="text-lg font-semibold text-slate-900">Basic information</h3>
                <p className="mt-1 text-sm text-slate-500">The essential details that identify your practice.</p>
              </div>

              <div className="grid gap-5 sm:grid-cols-2">
                <label className="block sm:col-span-2">
                  <span className="mb-2 block text-sm font-medium text-slate-700">Practice name</span>
                  <input value={practiceName} onChange={(e) => setPracticeName(e.target.value)} placeholder="Enter practice name" className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-400 focus:bg-white" />
                </label>
                <label className="block">
                  <span className="mb-2 block text-sm font-medium text-slate-700">Contact email</span>
                  <input type="email" value={email} onChange={(e) => setEmail(e.target.value)} placeholder="contact@example.com" className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-slate-400 focus:bg-white" />
                </label>
                <label className="block">
                  <span className="mb-2 block text-sm font-medium text-slate-700">Phone number</span>
                  <input value={phone} onChange={(e) => setPhone(e.target.value)} placeholder="+880..." className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-slate-400 focus:bg-white" />
                </label>
                <label className="block sm:col-span-2">
                  <span className="mb-2 block text-sm font-medium text-slate-700">Website</span>
                  <input value={website} onChange={(e) => setWebsite(e.target.value)} placeholder="https://" className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-slate-400 focus:bg-white" />
                </label>
                <label className="block sm:col-span-2">
                  <span className="mb-2 block text-sm font-medium text-slate-700">Practice address</span>
                  <textarea value={address} onChange={(e) => setAddress(e.target.value)} rows={3} placeholder="Street, city, postal code..." className="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-slate-400 focus:bg-white" />
                </label>
                <label className="block sm:col-span-2">
                  <span className="mb-2 block text-sm font-medium text-slate-700">About the practice</span>
                  <textarea value={description} onChange={(e) => setDescription(e.target.value)} rows={4} placeholder="Write a short introduction..." className="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-slate-400 focus:bg-white" />
                </label>
              </div>

              <div className="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                <p className="text-xs text-slate-400">Changes are local until connected to the practice API.</p>
                <button type="button" onClick={() => window.alert("Practice profile form is ready. Saving requires the practice API.")} className="rounded-xl bg-[#17384f] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#244d68]">
                  Save profile
                </button>
              </div>
            </div>
          </div>
        </section>

        <aside className="space-y-5">
          <div className="rounded-3xl border border-slate-200 bg-[#f8fafb] p-6">
            <div className="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-slate-700 shadow-sm">
              <Icon name="shield" size={22} />
            </div>
            <h3 className="mt-5 text-base font-semibold text-slate-900">Practice identity</h3>
            <p className="mt-2 text-sm leading-6 text-slate-500">
              Keep your contact information and practice details consistent throughout your workspace.
            </p>
            <div className="mt-5 space-y-3 text-sm text-slate-600">
              <div className="flex items-center gap-3"><Icon name="mail" size={17} /> Contact details</div>
              <div className="flex items-center gap-3"><Icon name="pin" size={17} /> Location information</div>
              <div className="flex items-center gap-3"><Icon name="globe" size={17} /> Online presence</div>
            </div>
          </div>
          <div className="rounded-3xl border border-dashed border-slate-300 p-6">
            <p className="text-sm font-semibold text-slate-800">Profile completeness</p>
            <p className="mt-2 text-sm leading-6 text-slate-500">
              Complete your practice details to prepare your workspace identity.
            </p>
            <div className="mt-5 h-2 overflow-hidden rounded-full bg-slate-200">
              <div className="h-full w-1/4 rounded-full bg-slate-500" />
            </div>
            <p className="mt-2 text-xs text-slate-400">Illustrative progress indicator</p>
          </div>
        </aside>
      </div>
    </div>
  )
}

/* ─────────────────────────────────────────────
   CREDENTIALS
───────────────────────────────────────────── */

export function PracticeCredentialsPage() {
  const [search, setSearch] = useState("")

  const categories = [
    { title: "Professional licenses", detail: "Medical and professional registration documents", icon: "badge" as const },
    { title: "Certifications", detail: "Specialty and continuing education certificates", icon: "shield" as const },
    { title: "Accreditations", detail: "Practice and facility accreditation records", icon: "building" as const },
    { title: "Supporting documents", detail: "Additional documents relevant to your practice", icon: "file" as const },
  ]

  const filtered = categories.filter((item) =>
    item.title.toLowerCase().includes(search.toLowerCase())
  )

  return (
    <div className="mx-auto max-w-7xl px-5 py-8 sm:px-8">
      <PageHeader
        eyebrow="Practice management / Compliance"
        title="Credentials & verification"
        description="Organize the licenses, certifications and supporting documents associated with your practice."
        icon="badge"
      />
      <PracticeTabs />

      <div className="mb-7 grid gap-4 sm:grid-cols-3">
        {[
          { label: "Documents added", value: "—", note: "No records loaded", icon: "file" as const },
          { label: "Verified credentials", value: "—", note: "Verification unavailable", icon: "shield" as const },
          { label: "Expiring soon", value: "—", note: "No expiry data", icon: "clock" as const },
        ].map((item) => (
          <div key={item.label} className="rounded-2xl border border-slate-200 bg-white p-5">
            <div className="flex items-center justify-between">
              <span className="text-sm text-slate-500">{item.label}</span>
              <span className="text-slate-400"><Icon name={item.icon} /></span>
            </div>
            <p className="mt-4 text-3xl font-semibold text-slate-900">{item.value}</p>
            <p className="mt-1 text-xs text-slate-400">{item.note}</p>
          </div>
        ))}
      </div>

      <div className="overflow-hidden rounded-3xl border border-slate-200 bg-white">
        <div className="flex flex-col gap-4 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 className="text-lg font-semibold text-slate-900">Credential library</h2>
            <p className="mt-1 text-sm text-slate-500">Browse the types of records you can organize.</p>
          </div>
          <button onClick={() => window.alert("Document upload will be available when the document storage API is connected.")} className="inline-flex items-center justify-center gap-2 rounded-xl bg-[#17384f] px-4 py-3 text-sm font-semibold text-white hover:bg-[#244d68]">
            <Icon name="upload" size={17} /> Upload document
          </button>
        </div>

        <div className="border-b border-slate-100 p-5">
          <div className="relative max-w-md">
            <span className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><Icon name="search" size={18} /></span>
            <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search credential categories..." className="w-full rounded-xl border border-slate-200 py-3 pl-10 pr-4 text-sm outline-none focus:border-slate-400" />
          </div>
        </div>

        <div className="grid gap-0 md:grid-cols-2">
          {filtered.map((item, index) => (
            <div key={item.title} className={`flex items-start gap-4 p-6 ${index % 2 === 0 ? "md:border-r" : ""} border-b border-slate-100`}>
              <div className="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-100 text-slate-700">
                <Icon name={item.icon} size={22} />
              </div>
              <div className="min-w-0 flex-1">
                <h3 className="font-semibold text-slate-900">{item.title}</h3>
                <p className="mt-1 text-sm leading-5 text-slate-500">{item.detail}</p>
                <button onClick={() => window.alert("This credential category is ready for document records once storage is connected.")} className="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#315b73] hover:text-slate-950">
                  Explore category <Icon name="arrow" size={15} />
                </button>
              </div>
            </div>
          ))}
          {filtered.length === 0 && (
            <div className="p-8 text-sm text-slate-500">No matching categories.</div>
          )}
        </div>
      </div>

      <div className="mt-6 flex items-start gap-3 rounded-2xl bg-[#f2f6f8] p-5">
        <span className="mt-0.5 text-slate-600"><Icon name="shield" /></span>
        <div>
          <p className="text-sm font-semibold text-slate-800">Credential handling</p>
          <p className="mt-1 text-sm leading-6 text-slate-500">
            Store only authorized documents and protect sensitive professional information. Verification status should come from a trusted verification service.
          </p>
        </div>
      </div>
    </div>
  )
}

/* ─────────────────────────────────────────────
   WEEKLY SCHEDULE
───────────────────────────────────────────── */

const weekdays = [
  "Monday",
  "Tuesday",
  "Wednesday",
  "Thursday",
  "Friday",
  "Saturday",
  "Sunday",
]

type DaySchedule = {
  enabled: boolean
  start: string
  end: string
}

export function PracticeSchedulePage() {
  const [days, setDays] = useState<DaySchedule[]>(
    weekdays.map(() => ({
      enabled: false,
      start: "09:00",
      end: "17:00",
    }))
  )

  const [slotLength, setSlotLength] = useState("30")
  const [breakTime, setBreakTime] = useState("13:00")
  const [showBreak, setShowBreak] = useState(false)

  function updateDay(index: number, patch: Partial<DaySchedule>) {
    setDays((current) =>
      current.map((day, i) => (i === index ? { ...day, ...patch } : day))
    )
  }

  const activeDays = days.filter((day) => day.enabled).length

  return (
    <div className="mx-auto max-w-7xl px-5 py-8 sm:px-8">
      <PageHeader
        eyebrow="Practice management / Operations"
        title="Weekly schedule"
        description="Set the regular operating hours for your practice and configure your weekly availability."
        icon="clock"
      />
      <PracticeTabs />

      <div className="grid gap-7 xl:grid-cols-[minmax(0,1fr)_310px]">
        <section className="overflow-hidden rounded-3xl border border-slate-200 bg-white">
          <div className="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 p-6">
            <div>
              <h2 className="text-lg font-semibold text-slate-900">Operating hours</h2>
              <p className="mt-1 text-sm text-slate-500">Configure each day independently.</p>
            </div>
            <span className="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
              {activeDays} of 7 days enabled
            </span>
          </div>

          <div className="divide-y divide-slate-100">
            {weekdays.map((day, index) => {
              const daySchedule = days[index]
              if (!daySchedule) return null

              return (
                <div key={day} className="grid gap-4 p-5 sm:grid-cols-[130px_1fr] sm:items-center">
                  <div className="flex items-center gap-3">
                    <button
                      type="button"
                      role="switch"
                      aria-checked={daySchedule.enabled}
                      onClick={() => updateDay(index, { enabled: !daySchedule.enabled })}
                      className={`relative h-6 w-11 shrink-0 rounded-full transition ${daySchedule.enabled ? "bg-[#315b73]" : "bg-slate-200"}`}
                    >
                      <span className={`absolute top-1 h-4 w-4 rounded-full bg-white shadow-sm transition-all ${daySchedule.enabled ? "left-6" : "left-1"}`} />
                    </button>
                    <span className={`text-sm font-semibold ${daySchedule.enabled ? "text-slate-900" : "text-slate-400"}`}>{day}</span>
                  </div>

                  {daySchedule.enabled ? (
                    <div className="flex flex-wrap items-center gap-3">
                      <label className="flex-1">
                        <span className="mb-1 block text-[11px] font-medium uppercase tracking-wide text-slate-400">Opens</span>
                        <input type="time" value={daySchedule.start} onChange={(e) => updateDay(index, { start: e.target.value })} className="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-slate-400" />
                      </label>
                      <span className="mt-5 text-slate-300">—</span>
                      <label className="flex-1">
                        <span className="mb-1 block text-[11px] font-medium uppercase tracking-wide text-slate-400">Closes</span>
                        <input type="time" value={daySchedule.end} onChange={(e) => updateDay(index, { end: e.target.value })} className="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-slate-400" />
                      </label>
                    </div>
                  ) : (
                    <div className="rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-400">
                      Closed
                    </div>
                  )}
                </div>
              )
            })}
          </div>

          <div className="border-t border-slate-100 bg-slate-50/70 p-6">
            <div className="flex flex-wrap items-center justify-between gap-3">
              <div>
                <p className="text-sm font-semibold text-slate-800">Schedule settings</p>
                <p className="mt-1 text-xs text-slate-500">Set default appointment preferences.</p>
              </div>
              <button onClick={() => window.alert("Schedule settings are prepared. Publishing requires the scheduling API.")} className="rounded-xl bg-[#17384f] px-5 py-3 text-sm font-semibold text-white hover:bg-[#244d68]">
                Save schedule
              </button>
            </div>
          </div>
        </section>

        <aside className="space-y-5">
          <div className="rounded-3xl bg-[#142d42] p-6 text-white">
            <div className="flex items-center justify-between">
              <span className="text-sm font-medium text-slate-300">Weekly overview</span>
              <Icon name="calendar" size={20} />
            </div>
            <p className="mt-6 text-5xl font-semibold tracking-tight">{activeDays}<span className="ml-2 text-lg font-normal text-slate-400">/ 7</span></p>
            <p className="mt-2 text-sm text-slate-300">Operating days selected</p>
            <div className="mt-6 grid grid-cols-7 gap-1.5">
              {weekdays.map((day, index) => (
                <div key={day} title={day} className={`flex h-8 items-center justify-center rounded-lg text-[10px] font-semibold ${days[index]?.enabled ? "bg-cyan-200 text-[#142d42]" : "bg-white/10 text-slate-400"}`}>
                  {day.slice(0, 1)}
                </div>
              ))}
            </div>
          </div>

          <div className="rounded-3xl border border-slate-200 bg-white p-6">
            <h3 className="font-semibold text-slate-900">Appointment preferences</h3>
            <label className="mt-5 block">
              <span className="mb-2 block text-sm text-slate-600">Default slot duration</span>
              <select value={slotLength} onChange={(e) => setSlotLength(e.target.value)} className="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm outline-none focus:border-slate-400">
                <option value="15">15 minutes</option>
                <option value="20">20 minutes</option>
                <option value="30">30 minutes</option>
                <option value="45">45 minutes</option>
                <option value="60">60 minutes</option>
              </select>
            </label>

            <div className="mt-5 border-t border-slate-100 pt-5">
              <label className="flex items-center justify-between gap-3">
                <span className="text-sm font-medium text-slate-700">Add a break period</span>
                <button type="button" role="switch" aria-checked={showBreak} onClick={() => setShowBreak(!showBreak)} className={`relative h-6 w-11 rounded-full transition ${showBreak ? "bg-[#315b73]" : "bg-slate-200"}`}>
                  <span className={`absolute top-1 h-4 w-4 rounded-full bg-white transition-all ${showBreak ? "left-6" : "left-1"}`} />
                </button>
              </label>
              {showBreak && (
                <label className="mt-4 block">
                  <span className="mb-2 block text-sm text-slate-500">Break starts at</span>
                  <input type="time" value={breakTime} onChange={(e) => setBreakTime(e.target.value)} className="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm outline-none focus:border-slate-400" />
                </label>
              )}
            </div>
          </div>

          <div className="rounded-2xl border border-dashed border-slate-300 p-5">
            <div className="flex items-center gap-2 text-slate-700">
              <Icon name="shield" size={18} />
              <p className="text-sm font-semibold">Publishing schedule</p>
            </div>
            <p className="mt-2 text-sm leading-6 text-slate-500">
              Review your operating hours before publishing them to appointment booking.
            </p>
          </div>
        </aside>
      </div>
    </div>
  )
}
