
"use client"

import { useState } from "react"

const days = [
  "Monday",
  "Tuesday",
  "Wednesday",
  "Thursday",
  "Friday",
  "Saturday",
  "Sunday",
] as const

type Day = (typeof days)[number]

type DaySchedule = {
  enabled: boolean
  start: string
  end: string
}

function ClockIcon() {
  return (
    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round">
      <circle cx="12" cy="12" r="9" />
      <path d="M12 7v5l3 2" />
    </svg>
  )
}

function CalendarIcon() {
  return (
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round">
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M16 3v4M8 3v4M3 10h18" />
    </svg>
  )
}

export default function AppointmentAvailabilityPage() {
  const [schedule, setSchedule] = useState<Record<Day, DaySchedule>>(
    Object.fromEntries(
      days.map((day) => [
        day,
        {
          enabled: day !== "Sunday",
          start: "09:00",
          end: "17:00",
        },
      ])
    ) as Record<Day, DaySchedule>
  )

  const [notice, setNotice] = useState("")

  function updateDay<K extends keyof DaySchedule>(
    day: Day,
    field: K,
    value: DaySchedule[K]
  ) {
    setSchedule((current) => ({
      ...current,
      [day]: {
        ...current[day],
        [field]: value,
      },
    }))
    setNotice("")
  }

  const activeDays = days.filter((day) => schedule[day].enabled).length

  return (
    <div className="min-h-screen bg-[#f7faf9] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-5xl space-y-6">
        <div>
          <div className="mb-2 flex items-center gap-2 text-sm text-slate-500">
            <ClockIcon />
            <span>Appointments / Availability</span>
          </div>

          <h1 className="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Availability
          </h1>

          <p className="mt-2 text-sm text-slate-500">
            Set your weekly working hours and appointment availability.
          </p>
        </div>

        <div className="grid gap-4 sm:grid-cols-3">
          <div className="rounded-2xl border border-slate-200 bg-white p-5">
            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
              <CalendarIcon />
            </div>
            <p className="mt-4 text-sm text-slate-500">Working days</p>
            <p className="mt-1 text-2xl font-bold text-slate-900">
              {activeDays}
              <span className="ml-1 text-sm font-medium text-slate-400">/ 7</span>
            </p>
          </div>

          <div className="rounded-2xl border border-slate-200 bg-white p-5">
            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
              <ClockIcon />
            </div>
            <p className="mt-4 text-sm text-slate-500">Schedule type</p>
            <p className="mt-1 text-lg font-bold text-slate-900">
              Weekly
            </p>
          </div>

          <div className="rounded-2xl border border-slate-200 bg-white p-5">
            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round">
                <path d="M12 3v18M3 12h18" />
              </svg>
            </div>
            <p className="mt-4 text-sm text-slate-500">Availability status</p>
            <p className="mt-1 text-lg font-bold text-amber-600">
              Not published
            </p>
          </div>
        </div>

        <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div className="border-b border-slate-100 p-5 sm:p-6">
            <h2 className="text-lg font-bold text-slate-900">
              Weekly working hours
            </h2>
            <p className="mt-1 text-sm text-slate-500">
              Choose the days and hours when you are available.
            </p>
          </div>

          <div className="divide-y divide-slate-100">
            {days.map((day) => {
              const item = schedule[day]

              return (
                <div
                  key={day}
                  className="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between"
                >
                  <div className="flex items-center gap-3 sm:w-40">
                    <input
                      type="checkbox"
                      checked={item.enabled}
                      onChange={(event) =>
                        updateDay(day, "enabled", event.target.checked)
                      }
                      aria-label={`Enable ${day}`}
                      className="h-4 w-4 rounded border-slate-300 accent-teal-600"
                    />
                    <span
                      className={`text-sm font-semibold ${
                        item.enabled ? "text-slate-800" : "text-slate-400"
                      }`}
                    >
                      {day}
                    </span>
                  </div>

                  {item.enabled ? (
                    <div className="flex flex-wrap items-center gap-3">
                      <label className="space-y-1">
                        <span className="block text-xs text-slate-400">
                          Start time
                        </span>
                        <input
                          type="time"
                          value={item.start}
                          onChange={(event) =>
                            updateDay(day, "start", event.target.value)
                          }
                          className="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                        />
                      </label>

                      <span className="mt-5 text-sm text-slate-400">to</span>

                      <label className="space-y-1">
                        <span className="block text-xs text-slate-400">
                          End time
                        </span>
                        <input
                          type="time"
                          value={item.end}
                          onChange={(event) =>
                            updateDay(day, "end", event.target.value)
                          }
                          className="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-100"
                        />
                      </label>
                    </div>
                  ) : (
                    <span className="text-sm font-medium text-slate-400 sm:mr-16">
                      Unavailable
                    </span>
                  )}
                </div>
              )
            })}
          </div>

          <div className="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">
            <p className="text-xs text-slate-500">
              Changes are currently local to this page and are not saved.
            </p>

            <button
              type="button"
              onClick={() =>
                setNotice(
                  "Preview updated. Connect the availability API to publish and save these hours."
                )
              }
              className="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700"
            >
              Save availability
            </button>
          </div>
        </section>

        {notice && (
          <div
            role="status"
            className="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800"
          >
            {notice}
          </div>
        )}

        <div className="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm leading-6 text-blue-800">
          <strong>Note:</strong> This is a UI preview. Availability changes are
          not persisted or published until the backend scheduling API is
          connected.
        </div>
      </div>
    </div>
  )
}
