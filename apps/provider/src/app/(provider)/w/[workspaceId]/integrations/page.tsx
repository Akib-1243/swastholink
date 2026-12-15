"use client"

import Link from "next/link"
import { useParams } from "next/navigation"
import { useMemo, useState } from "react"
import type { ReactNode } from "react"

type IntegrationCategory =
  "All" | "Clinical" | "Operations" | "Communication" | "Payments"

type Integration = {
  id: string
  name: string
  category: Exclude<IntegrationCategory, "All">
  description: string
  initials: string
  color: string
  background: string
  detail: string
}

const integrations: Integration[] = [
  {
    id: "ehr",
    name: "EHR / EMR",
    category: "Clinical",
    description: "Electronic health record connectivity",
    initials: "EHR",
    color: "text-violet-700",
    background: "bg-violet-100",
    detail:
      "Connect an external health record system to exchange authorized clinical information.",
  },
  {
    id: "lab",
    name: "Laboratory systems",
    category: "Clinical",
    description: "Lab orders and result exchange",
    initials: "LAB",
    color: "text-cyan-700",
    background: "bg-cyan-100",
    detail:
      "Prepare connectivity for laboratory order submission and result retrieval.",
  },
  {
    id: "imaging",
    name: "Imaging systems",
    category: "Clinical",
    description: "Imaging and diagnostic workflows",
    initials: "IMG",
    color: "text-blue-700",
    background: "bg-blue-100",
    detail:
      "Support imaging workflow connections and diagnostic report exchange.",
  },
  {
    id: "calendar",
    name: "Calendar",
    category: "Operations",
    description: "Appointment calendar synchronization",
    initials: "CAL",
    color: "text-emerald-700",
    background: "bg-emerald-100",
    detail: "Plan a calendar connection for appointment synchronization.",
  },
  {
    id: "storage",
    name: "Cloud storage",
    category: "Operations",
    description: "Secure document storage",
    initials: "DOC",
    color: "text-amber-700",
    background: "bg-amber-100",
    detail: "Configure secure document storage and file access permissions.",
  },
  {
    id: "messaging",
    name: "Messaging",
    category: "Communication",
    description: "Patient communication services",
    initials: "MSG",
    color: "text-pink-700",
    background: "bg-pink-100",
    detail:
      "Configure an approved messaging provider for patient communication.",
  },
  {
    id: "payments",
    name: "Payment gateway",
    category: "Payments",
    description: "Payment processing connectivity",
    initials: "PAY",
    color: "text-indigo-700",
    background: "bg-indigo-100",
    detail:
      "Set up a payment provider and review its required security configuration.",
  },
]

const categories: IntegrationCategory[] = [
  "All",
  "Clinical",
  "Operations",
  "Communication",
  "Payments",
]

function IntegrationMark({
  initials,
  color,
  background,
}: {
  initials: string
  color: string
  background: string
}) {
  return (
    <div
      className={`flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl ${background} ${color}`}
    >
      <span className="text-xs font-extrabold tracking-wide">{initials}</span>
    </div>
  )
}

function NetworkArtwork() {
  return (
    <svg
      viewBox="0 0 520 260"
      className="h-auto w-full max-w-[510px]"
      fill="none"
      aria-hidden="true"
    >
      <defs>
        <linearGradient
          id="network-line"
          x1="90"
          y1="40"
          x2="420"
          y2="220"
          gradientUnits="userSpaceOnUse"
        >
          <stop stopColor="#818CF8" />
          <stop offset="1" stopColor="#67E8F9" />
        </linearGradient>
        <linearGradient
          id="network-core"
          x1="210"
          y1="75"
          x2="310"
          y2="180"
          gradientUnits="userSpaceOnUse"
        >
          <stop stopColor="#6366F1" />
          <stop offset="1" stopColor="#0891B2" />
        </linearGradient>
      </defs>
      <circle
        cx="260"
        cy="130"
        r="100"
        stroke="white"
        strokeOpacity=".08"
        strokeDasharray="4 7"
      />
      <circle cx="260" cy="130" r="70" stroke="white" strokeOpacity=".1" />
      <path
        d="M260 130 115 55M260 130 407 55M260 130 105 205M260 130 410 205M260 130 260 25"
        stroke="url(#network-line)"
        strokeWidth="2"
        strokeDasharray="5 6"
      />
      <path
        d="M260 130 260 225"
        stroke="url(#network-line)"
        strokeWidth="2"
        strokeDasharray="5 6"
      />
      <circle
        cx="115"
        cy="55"
        r="24"
        fill="#312E81"
        stroke="#A5B4FC"
        strokeWidth="1.5"
      />
      <circle
        cx="407"
        cy="55"
        r="24"
        fill="#164E63"
        stroke="#67E8F9"
        strokeWidth="1.5"
      />
      <circle
        cx="105"
        cy="205"
        r="24"
        fill="#164E63"
        stroke="#67E8F9"
        strokeWidth="1.5"
      />
      <circle
        cx="410"
        cy="205"
        r="24"
        fill="#312E81"
        stroke="#A5B4FC"
        strokeWidth="1.5"
      />
      <circle
        cx="260"
        cy="25"
        r="19"
        fill="#164E63"
        stroke="#67E8F9"
        strokeWidth="1.5"
      />
      <circle
        cx="260"
        cy="225"
        r="19"
        fill="#312E81"
        stroke="#A5B4FC"
        strokeWidth="1.5"
      />
      <g
        stroke="white"
        strokeWidth="1.8"
        strokeLinecap="round"
        strokeLinejoin="round"
      >
        <path d="M108 55h14M115 48v14" />
        <path d="M400 50h14M400 56h14M400 62h9" />
        <path d="M98 205h14M105 198v14" />
        <path d="M403 199h14v12h-14zM406 196v-3h8v3" />
        <path d="M253 25h14M260 18v14" />
        <path d="M253 225h14M260 218v14" />
      </g>
      <circle
        cx="260"
        cy="130"
        r="48"
        fill="url(#network-core)"
        stroke="#C7D2FE"
        strokeOpacity=".8"
        strokeWidth="1.5"
      />
      <circle cx="260" cy="130" r="37" stroke="white" strokeOpacity=".3" />
      <path
        d="M260 105v50M235 130h50"
        stroke="white"
        strokeWidth="5"
        strokeLinecap="round"
      />
      <circle cx="260" cy="130" r="7" fill="white" />
      <circle cx="185" cy="91" r="3" fill="#A5B4FC" />
      <circle cx="338" cy="169" r="3" fill="#67E8F9" />
      <circle cx="330" cy="80" r="2.5" fill="#A5B4FC" />
    </svg>
  )
}

export default function IntegrationsPage() {
  const params = useParams<{ workspaceId: string }>()
  const workspaceId = params.workspaceId
  const [category, setCategory] = useState<IntegrationCategory>("All")
  const [selected, setSelected] = useState<Integration | null>(null)
  const [search, setSearch] = useState("")

  const filteredIntegrations = useMemo(() => {
    return integrations.filter((item) => {
      const matchesCategory = category === "All" || item.category === category
      const matchesSearch =
        item.name.toLowerCase().includes(search.toLowerCase()) ||
        item.description.toLowerCase().includes(search.toLowerCase())

      return matchesCategory && matchesSearch
    })
  }, [category, search])

  return (
    <main className="min-h-screen bg-[#f5f7fb] p-4 text-slate-900 sm:p-6 lg:p-8">
      <div className="mx-auto max-w-[1500px] space-y-7">
        <header className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <div className="mb-2 flex items-center gap-2 text-xs font-bold tracking-[0.18em] text-cyan-700 uppercase">
              <span className="h-1.5 w-1.5 rounded-full bg-cyan-500" />
              Platform connections
            </div>
            <h1 className="text-3xl font-bold tracking-tight text-slate-950">
              Integrations
            </h1>
            <p className="mt-1.5 text-sm text-slate-500">
              Manage the services and systems that work with your practice.
            </p>
          </div>
          <div className="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-medium text-slate-500 shadow-sm">
            <span className="h-2 w-2 rounded-full bg-slate-300" />
            Connection status not yet synced
          </div>
        </header>

        <section className="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
          {[
            {
              title: "External systems",
              description: "Browse connected system types",
              href: "systems",
              icon: "🖥️",
            },
            {
              title: "Connections",
              description: "Manage connection details",
              href: "connections",
              icon: "🔌",
            },
            {
              title: "Data exchanges",
              description: "Inspect inbound and outbound data",
              href: "exchanges",
              icon: "🔄",
            },
            {
              title: "Synchronization",
              description: "Monitor sync activity",
              href: "synchronization",
              icon: "⚡",
            },
          ].map((item) => (
            <Link
              key={item.href}
              href={`/w/${workspaceId}/integrations/${item.href}`}
              className="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg"
            >
              <div className="flex items-center justify-between">
                <span className="text-2xl">{item.icon}</span>
                <span className="text-indigo-500 transition group-hover:translate-x-1">
                  →
                </span>
              </div>
              <h3 className="mt-4 font-bold text-slate-900">{item.title}</h3>
              <p className="mt-1 text-xs text-slate-500">{item.description}</p>
            </Link>
          ))}
        </section>

        <section className="relative overflow-hidden rounded-[28px] bg-[#101936] px-6 py-7 text-white shadow-xl shadow-slate-900/10 sm:px-9 sm:py-9">
          <div className="pointer-events-none absolute -top-32 -right-20 h-80 w-80 rounded-full border border-white/10" />
          <div className="pointer-events-none absolute -top-16 -right-5 h-64 w-64 rounded-full border border-white/10" />
          <div className="pointer-events-none absolute bottom-[-120px] left-[35%] h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl" />
          <div className="relative grid items-center gap-6 lg:grid-cols-[1fr_1fr]">
            <div className="max-w-xl">
              <div className="inline-flex items-center gap-2 rounded-full border border-indigo-300/20 bg-indigo-300/10 px-3 py-1.5 text-[11px] font-semibold tracking-[0.16em] text-indigo-200 uppercase">
                <span className="h-1.5 w-1.5 rounded-full bg-cyan-300" />
                Connected healthcare ecosystem
              </div>
              <h2 className="mt-5 text-3xl leading-tight font-bold tracking-tight sm:text-4xl">
                Your practice,
                <br />
                <span className="text-cyan-300">working together.</span>
              </h2>
              <p className="mt-4 max-w-md text-sm leading-6 text-slate-300">
                Bring clinical systems, communication tools and daily operations
                into one connected workspace.
              </p>
              <div className="mt-7 flex flex-wrap gap-3">
                <a
                  href="#integration-directory"
                  className="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-bold text-slate-900 transition hover:bg-cyan-50"
                >
                  Explore integrations
                  <svg
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    aria-hidden="true"
                  >
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg>
                </a>
                <div className="inline-flex items-center rounded-xl border border-white/15 px-4 py-3 text-xs font-medium text-slate-300">
                  Secure connection workflows
                </div>
              </div>
            </div>
            <div className="relative flex justify-center">
              <NetworkArtwork />
            </div>
          </div>
        </section>

        <div className="grid gap-4 sm:grid-cols-3">
          <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-sm font-medium text-slate-500">
                Available integrations
              </span>
              <span className="rounded-xl bg-indigo-50 p-2.5 text-indigo-600">
                <svg
                  width="19"
                  height="19"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="1.7"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  aria-hidden="true"
                >
                  <rect x="3" y="3" width="7" height="7" rx="1.5" />
                  <rect x="14" y="3" width="7" height="7" rx="1.5" />
                  <rect x="3" y="14" width="7" height="7" rx="1.5" />
                  <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>
              </span>
            </div>
            <div className="mt-4 text-3xl font-bold">{integrations.length}</div>
            <p className="mt-1 text-xs text-slate-400">
              Integration categories and options
            </p>
          </div>
          <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-sm font-medium text-slate-500">
                Connected services
              </span>
              <span className="rounded-xl bg-emerald-50 p-2.5 text-emerald-600">
                <svg
                  width="19"
                  height="19"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="1.7"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  aria-hidden="true"
                >
                  <path d="M20 7 10 17l-5-5" />
                  <path d="M21 12a9 9 0 1 1-5.6-8.35" />
                </svg>
              </span>
            </div>
            <div className="mt-4 text-3xl font-bold">—</div>
            <p className="mt-1 text-xs text-slate-400">
              Awaiting connection status from API
            </p>
          </div>
          <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-sm font-medium text-slate-500">
                Connection health
              </span>
              <span className="rounded-xl bg-cyan-50 p-2.5 text-cyan-700">
                <svg
                  width="19"
                  height="19"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="1.7"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  aria-hidden="true"
                >
                  <path d="M3 12h4l3-8 4 16 3-8h4" />
                </svg>
              </span>
            </div>
            <div className="mt-4 text-xl font-bold">Not monitored</div>
            <p className="mt-1 text-xs text-slate-400">
              Health checks require integration services
            </p>
          </div>
        </div>

        <section id="integration-directory" className="space-y-5">
          <div className="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <div>
              <h2 className="text-xl font-bold tracking-tight text-slate-900">
                Integration directory
              </h2>
              <p className="mt-1 text-sm text-slate-500">
                Explore connection options for your workspace.
              </p>
            </div>
            <div className="relative w-full lg:max-w-xs">
              <svg
                className="absolute top-1/2 left-3 -translate-y-1/2 text-slate-400"
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.8"
                strokeLinecap="round"
                aria-hidden="true"
              >
                <circle cx="10.8" cy="10.8" r="6.8" />
                <path d="m16 16 4.5 4.5" />
              </svg>
              <input
                value={search}
                onChange={(event) => setSearch(event.target.value)}
                placeholder="Search integrations..."
                className="w-full rounded-xl border border-slate-200 bg-white py-3 pr-4 pl-10 text-sm transition outline-none focus:border-cyan-300 focus:ring-4 focus:ring-cyan-50"
              />
            </div>
          </div>

          <div className="flex gap-2 overflow-x-auto pb-1">
            {categories.map((item) => (
              <button
                key={item}
                type="button"
                onClick={() => setCategory(item)}
                className={`shrink-0 rounded-full px-4 py-2.5 text-xs font-semibold transition ${category === item ? "bg-[#172554] text-white shadow-md shadow-slate-900/10" : "border border-slate-200 bg-white text-slate-500 hover:border-slate-300 hover:text-slate-800"}`}
              >
                {item}
              </button>
            ))}
          </div>

          <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            {filteredIntegrations.map((item) => (
              <article
                key={item.id}
                className="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-lg hover:shadow-slate-900/5"
              >
                <div className="flex items-start justify-between gap-3">
                  <IntegrationMark
                    initials={item.initials}
                    color={item.color}
                    background={item.background}
                  />
                  <span className="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-semibold tracking-wide text-slate-400 uppercase">
                    {item.category}
                  </span>
                </div>
                <h3 className="mt-5 font-bold text-slate-900">{item.name}</h3>
                <p className="mt-1.5 min-h-10 text-sm leading-5 text-slate-500">
                  {item.description}
                </p>
                <div className="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                  <span className="inline-flex items-center gap-2 text-xs font-medium text-slate-400">
                    <span className="h-2 w-2 rounded-full bg-slate-300" />
                    Not connected
                  </span>
                  <button
                    type="button"
                    onClick={() => setSelected(item)}
                    className="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50"
                  >
                    View details
                    <svg
                      width="14"
                      height="14"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      strokeWidth="2"
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      aria-hidden="true"
                    >
                      <path d="m9 18 6-6-6-6" />
                    </svg>
                  </button>
                </div>
              </article>
            ))}
          </div>

          {filteredIntegrations.length === 0 && (
            <div className="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center">
              <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                <svg
                  width="22"
                  height="22"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="1.8"
                  strokeLinecap="round"
                  aria-hidden="true"
                >
                  <circle cx="10.8" cy="10.8" r="6.8" />
                  <path d="m16 16 4.5 4.5" />
                </svg>
              </div>
              <h3 className="mt-4 font-semibold text-slate-800">
                No integrations found
              </h3>
              <p className="mt-1 text-sm text-slate-500">
                Try another search term or category.
              </p>
              <button
                type="button"
                onClick={() => {
                  setSearch("")
                  setCategory("All")
                }}
                className="mt-4 text-sm font-semibold text-indigo-700 hover:text-indigo-900"
              >
                Clear filters
              </button>
            </div>
          )}
        </section>

        {selected && (
          <div
            className="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 p-0 backdrop-blur-sm sm:items-center sm:p-5"
            onMouseDown={(event) => {
              if (event.target === event.currentTarget) setSelected(null)
            }}
          >
            <section
              role="dialog"
              aria-modal="true"
              aria-labelledby="integration-detail-title"
              className="w-full max-w-lg rounded-t-3xl bg-white p-6 shadow-2xl sm:rounded-3xl sm:p-7"
            >
              <div className="flex items-start justify-between gap-4">
                <div className="flex items-center gap-3">
                  <IntegrationMark
                    initials={selected.initials}
                    color={selected.color}
                    background={selected.background}
                  />
                  <div>
                    <p className="text-[10px] font-bold tracking-[0.15em] text-slate-400 uppercase">
                      {selected.category}
                    </p>
                    <h2
                      id="integration-detail-title"
                      className="mt-1 text-xl font-bold text-slate-900"
                    >
                      {selected.name}
                    </h2>
                  </div>
                </div>
                <button
                  type="button"
                  onClick={() => setSelected(null)}
                  aria-label="Close details"
                  className="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                  <svg
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="1.8"
                    strokeLinecap="round"
                    aria-hidden="true"
                  >
                    <path d="m18 6-12 12M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <div className="mt-6 rounded-2xl bg-slate-50 p-4">
                <div className="flex items-center gap-2 text-xs font-semibold text-slate-600">
                  <span className="h-2 w-2 rounded-full bg-slate-300" />
                  Connection not configured
                </div>
                <p className="mt-3 text-sm leading-6 text-slate-500">
                  {selected.detail}
                </p>
              </div>
              <div className="mt-5 space-y-3">
                <div className="flex items-start gap-3">
                  <span className="mt-0.5 rounded-lg bg-indigo-50 p-2 text-indigo-600">
                    <svg
                      width="16"
                      height="16"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      strokeWidth="1.8"
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      aria-hidden="true"
                    >
                      <path d="M12 3 4 7v5c0 5 8 9 8 9s8-4 8-9V7l-8-4Z" />
                      <path d="m9 12 2 2 4-4" />
                    </svg>
                  </span>
                  <div>
                    <p className="text-sm font-semibold text-slate-800">
                      Secure credentials
                    </p>
                    <p className="mt-0.5 text-xs leading-5 text-slate-500">
                      Connection credentials must be stored securely by the
                      backend.
                    </p>
                  </div>
                </div>
                <div className="flex items-start gap-3">
                  <span className="mt-0.5 rounded-lg bg-cyan-50 p-2 text-cyan-700">
                    <svg
                      width="16"
                      height="16"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      strokeWidth="1.8"
                      strokeLinecap="round"
                      strokeLinejoin="round"
                      aria-hidden="true"
                    >
                      <path d="M4 5h16M4 12h16M4 19h16" />
                      <circle cx="8" cy="5" r="1.5" fill="currentColor" />
                      <circle cx="16" cy="12" r="1.5" fill="currentColor" />
                      <circle cx="10" cy="19" r="1.5" fill="currentColor" />
                    </svg>
                  </span>
                  <div>
                    <p className="text-sm font-semibold text-slate-800">
                      Configuration
                    </p>
                    <p className="mt-0.5 text-xs leading-5 text-slate-500">
                      Provider-specific settings and permissions need to be
                      configured.
                    </p>
                  </div>
                </div>
              </div>
              <div className="mt-7 flex gap-3">
                <button
                  type="button"
                  onClick={() => setSelected(null)}
                  className="flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                  Close
                </button>
                <button
                  type="button"
                  onClick={() => setSelected(null)}
                  className="flex-1 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"
                >
                  Got it
                </button>
              </div>
            </section>
          </div>
        )}
      </div>
    </main>
  )
}
