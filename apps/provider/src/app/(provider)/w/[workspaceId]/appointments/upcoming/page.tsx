
"use client"

import { useState } from "react"

const filters = ["All", "Today", "Tomorrow", "This week"]

function CalendarIcon() {
  return (
    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round">
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M16 3v4M8 3v4M3 10h18" />
    </svg>
  )
}

function ClockIcon() {
  return (
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round">
      <circle cx="12" cy="12" r="9" />
      <path d="M12 7v5l3 2" />
    </svg>
  )
}

function EmptyIcon() {
  return (
    <svg viewBox="0 0 24 24" width="44" height="44" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M16 3v4M8 3v4M3 10h18M9 15h6" />
    </svg>
  )
}

export default function UpcomingAppointmentsPage() {
  const [filter, setFilter] = useState("All")

  return (
    <div className="px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-6">
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <div className="mb-2 flex items-center gap-2 text-sm text-slate-500">
              <CalendarIcon />
              <span>Appointments / Upcoming</span>
            </div>

            <h2 className="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
              Upcoming Appointments
            </h2>

            <p className="mt-2 text-sm text-slate-500">
              Keep track of your scheduled patient visits.
            </p>
          </div>

          <div className="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 shadow-sm">
            <ClockIcon />
            <span>Appointment schedule</span>
          </div>
        </div>

        <div className="grid gap-4 sm:grid-cols-3">
          {[
            {
              title: "Total upcoming",
              value: "—",
              description: "Scheduled visits",
              icon: <CalendarIcon />,
              color: "bg-teal-50 text-teal-700",
            },
            {
              title: "Today's visits",
              value: "—",
              description: "Appointments today",
              icon: <ClockIcon />,
              color: "bg-blue-50 text-blue-700",
            },
            {
              title: "Pending confirmation",
              value: "—",
              description: "Awaiting confirmation",
              icon: <EmptyIcon />,
              color: "bg-violet-50 text-violet-700",
            },
          ].map((item) => (
            <div
              key={item.title}
              className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
              <div className={`flex h-11 w-11 items-center justify-center rounded-xl ${item.color}`}>
                {item.icon}
              </div>
              <p className="mt-4 text-sm font-medium text-slate-500">
                {item.title}
              </p>
              <p className="mt-1 text-2xl font-bold text-slate-900">
                {item.value}
              </p>
              <p className="mt-1 text-xs text-slate-400">
                {item.description}
              </p>
            </div>
          ))}
        </div>

        <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div className="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h3 className="font-bold text-slate-900">
                Appointment schedule
              </h3>
              <p className="mt-1 text-sm text-slate-500">
                View visits by date.
              </p>
            </div>

            <div className="flex flex-wrap gap-2">
              {filters.map((item) => (
                <button
                  key={item}
                  type="button"
                  onClick={() => setFilter(item)}
                  aria-pressed={filter === item}
                  className={`rounded-lg px-3 py-2 text-xs font-semibold transition ${
                    filter === item
                      ? "bg-teal-600 text-white"
                      : "border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"
                  }`}
                >
                  {item}
                </button>
              ))}
            </div>
          </div>

          <div className="flex flex-col items-center px-5 py-16 text-center">
            <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-teal-600">
              <EmptyIcon />
            </div>

            <h3 className="mt-4 text-base font-bold text-slate-800">
              No upcoming appointments
            </h3>

            <p className="mt-2 max-w-md text-sm leading-6 text-slate-500">
              {filter === "All"
                ? "Your scheduled appointments will appear here once appointment data is connected."
                : `No appointment information is currently available for ${filter.toLowerCase()}.`}
            </p>
          </div>

          <div className="border-t border-slate-100 bg-slate-50/70 px-5 py-3">
            <p className="text-xs text-slate-500">
              Appointment records are not connected yet.
            </p>
          </div>
        </section>

        <div className="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-800">
          <strong>Data connection pending:</strong> This page is ready for the appointment API. No patient or appointment records are being fabricated.
        </div>
      </div>
    </div>
  )
}
