
"use client"

import type { ReactNode } from "react"
import Link from "next/link"
import { usePathname } from "next/navigation"

const navigation = [
  {
    label: "Calendar",
    path: "calendar",
    icon: (
      <>
        <rect x="3" y="5" width="18" height="16" rx="2" />
        <path d="M16 3v4M8 3v4M3 10h18" />
      </>
    ),
  },
  {
    label: "Requests",
    path: "requests",
    icon: (
      <>
        <rect x="3" y="4" width="18" height="16" rx="2" />
        <path d="M3 12h5l2 3h4l2-3h5" />
      </>
    ),
  },
  {
    label: "Upcoming",
    path: "upcoming",
    icon: (
      <>
        <circle cx="12" cy="12" r="9" />
        <path d="M12 7v5l3 2" />
      </>
    ),
  },
  {
    label: "Availability",
    path: "availability",
    icon: (
      <>
        <rect x="3" y="5" width="18" height="16" rx="2" />
        <path d="M16 3v4M8 3v4M3 10h18M8 15h3" />
      </>
    ),
  },
]

export default function Layout({ children }: { children: ReactNode }) {
  const pathname = usePathname()
  const basePath = pathname.split("/appointments")[0] + "/appointments"

  return (
    <div className="min-h-screen bg-[#f7faf9]">
      <div className="border-b border-slate-200 bg-white">
        <div className="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
          <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p className="text-xs font-semibold uppercase tracking-[0.15em] text-teal-700">
                Provider workspace
              </p>
              <h1 className="mt-1 text-xl font-bold text-slate-900">
                Appointments
              </h1>
            </div>

            <div className="flex items-center gap-2 self-start rounded-xl bg-teal-50 px-3 py-2 text-xs font-semibold text-teal-700 sm:self-auto">
              <span className="h-2 w-2 rounded-full bg-teal-500" />
              Scheduling workspace
            </div>
          </div>

          <nav
            aria-label="Appointment navigation"
            className="mt-5 flex gap-2 overflow-x-auto pb-3"
          >
            {navigation.map((item) => {
              const href = `${basePath}/${item.path}`
              const active = pathname === href ||
                pathname.startsWith(`${href}/`)

              return (
                <Link
                  key={item.path}
                  href={href}
                  aria-current={active ? "page" : undefined}
                  className={`flex shrink-0 items-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold transition ${
                    active
                      ? "bg-teal-600 text-white shadow-sm"
                      : "border border-slate-200 bg-white text-slate-600 hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700"
                  }`}
                >
                  <svg
                    viewBox="0 0 24 24"
                    width="18"
                    height="18"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="1.7"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    aria-hidden="true"
                  >
                    {item.icon}
                  </svg>
                  {item.label}
                </Link>
              )
            })}
          </nav>
        </div>
      </div>

      <main>{children}</main>
    </div>
  )
}
