
"use client"

import { useState } from "react"

const filters = ["All requests", "Pending", "Accepted", "Declined"]

function InboxIcon() {
  return (
    <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round">
      <rect x="3" y="4" width="18" height="16" rx="2" />
      <path d="M3 13h5l2 3h4l2-3h5" />
    </svg>
  )
}

function EmptyIcon() {
  return (
    <svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
      <rect x="3" y="4" width="18" height="16" rx="2" />
      <path d="M3 10h18M8 15h3" />
    </svg>
  )
}

export default function AppointmentRequestsPage() {
  const [filter, setFilter] = useState("All requests")

  return (
    <div className="min-h-screen bg-[#f7faf9] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-6">
        <div className="flex items-center gap-3">
          <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
            <InboxIcon />
          </div>
          <div>
            <p className="text-sm text-slate-500">Appointments / Requests</p>
            <h1 className="text-2xl font-bold text-slate-900">
              Appointment Requests
            </h1>
          </div>
        </div>

        <div className="grid gap-4 sm:grid-cols-3">
          {[
            { label: "Total requests", value: "—" },
            { label: "Pending requests", value: "—" },
            { label: "Reviewed requests", value: "—" },
          ].map((item) => (
            <div key={item.label} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <p className="text-sm text-slate-500">{item.label}</p>
              <p className="mt-2 text-2xl font-bold text-slate-900">{item.value}</p>
            </div>
          ))}
        </div>

        <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div className="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h2 className="font-bold text-slate-900">Request inbox</h2>
              <p className="mt-1 text-sm text-slate-500">
                Review incoming appointment requests.
              </p>
            </div>

            <div className="flex flex-wrap gap-2">
              {filters.map((item) => (
                <button
                  key={item}
                  type="button"
                  onClick={() => setFilter(item)}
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
            <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
              <EmptyIcon />
            </div>

            <h3 className="mt-4 font-semibold text-slate-800">
              No appointment requests
            </h3>

            <p className="mt-2 max-w-md text-sm leading-6 text-slate-500">
              {filter === "All requests"
                ? "Incoming appointment requests will appear here when the appointment service is connected."
                : `There are currently no ${filter.toLowerCase()} to display.`}
            </p>
          </div>

          <div className="border-t border-slate-100 bg-slate-50/70 px-5 py-3">
            <p className="text-xs text-slate-500">
              Request information will be loaded from the appointment API.
            </p>
          </div>
        </section>

        <div className="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-800">
          <strong>Backend connection pending:</strong> Request filtering is a UI preview. No real patient requests are loaded or modified.
        </div>
      </div>
    </div>
  )
}
