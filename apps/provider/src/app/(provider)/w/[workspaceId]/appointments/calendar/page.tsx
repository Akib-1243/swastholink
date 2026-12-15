
"use client"

import { useMemo, useState } from "react"

const weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"]

function CalendarIcon() {
  return (
    <svg
      width="22"
      height="22"
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.7"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M16 3v4M8 3v4M3 10h18" />
    </svg>
  )
}

function ChevronIcon({ direction }: { direction: "left" | "right" }) {
  return (
    <svg
      width="18"
      height="18"
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="2"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      {direction === "left" ? (
        <path d="m15 18-6-6 6-6" />
      ) : (
        <path d="m9 18 6-6-6-6" />
      )}
    </svg>
  )
}

function EmptyCalendarIcon() {
  return (
    <svg
      width="42"
      height="42"
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.4"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M16 3v4M8 3v4M3 10h18M9 15h6" />
    </svg>
  )
}

export default function AppointmentsCalendarPage() {
  const [currentDate, setCurrentDate] = useState(() => new Date())
  const [selectedDate, setSelectedDate] = useState(() => {
    const today = new Date()
    return `${today.getFullYear()}-${today.getMonth()}-${today.getDate()}`
  })

  const year = currentDate.getFullYear()
  const month = currentDate.getMonth()

  const monthLabel = currentDate.toLocaleDateString("en-US", {
    month: "long",
    year: "numeric",
  })

  const days = useMemo(() => {
    const firstDay = new Date(year, month, 1).getDay()
    const totalDays = new Date(year, month + 1, 0).getDate()

    return [
      ...Array.from({ length: firstDay }, () => null),
      ...Array.from({ length: totalDays }, (_, index) => index + 1),
    ]
  }, [year, month])

  const today = new Date()
  const todayKey = `${today.getFullYear()}-${today.getMonth()}-${today.getDate()}`

  function changeMonth(offset: number) {
    setCurrentDate(new Date(year, month + offset, 1))
  }

  function getDateKey(day: number) {
    return `${year}-${month}-${day}`
  }

  return (
    <div className="min-h-screen bg-[#f7faf9] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-6">
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <div className="mb-2 flex items-center gap-2 text-sm text-slate-500">
              <CalendarIcon />
              <span>Appointments / Calendar</span>
            </div>

            <h1 className="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
              Appointment Calendar
            </h1>

            <p className="mt-2 text-sm text-slate-500">
              View and manage your appointment schedule.
            </p>
          </div>

          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={() => {
                const now = new Date()
                setCurrentDate(now)
                setSelectedDate(
                  `${now.getFullYear()}-${now.getMonth()}-${now.getDate()}`
                )
              }}
              className="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
            >
              Today
            </button>
          </div>
        </div>

        <div className="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
          <section className="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div className="mb-6 flex items-center justify-between gap-3">
              <div>
                <h2 className="text-lg font-bold text-slate-900">
                  {monthLabel}
                </h2>
                <p className="mt-1 text-xs text-slate-500">
                  Select a date to view its schedule
                </p>
              </div>

              <div className="flex items-center gap-2">
                <button
                  type="button"
                  onClick={() => changeMonth(-1)}
                  aria-label="Previous month"
                  className="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50"
                >
                  <ChevronIcon direction="left" />
                </button>

                <button
                  type="button"
                  onClick={() => changeMonth(1)}
                  aria-label="Next month"
                  className="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50"
                >
                  <ChevronIcon direction="right" />
                </button>
              </div>
            </div>

            <div className="grid grid-cols-7 border-b border-slate-100 pb-3">
              {weekdays.map((day) => (
                <div
                  key={day}
                  className="text-center text-xs font-semibold text-slate-400"
                >
                  {day}
                </div>
              ))}
            </div>

            <div className="mt-2 grid grid-cols-7 gap-y-2">
              {days.map((day, index) => {
                if (day === null) {
                  return <div key={`empty-${index}`} className="h-12 sm:h-16" />
                }

                const dateKey = getDateKey(day)
                const isToday = dateKey === todayKey
                const isSelected = dateKey === selectedDate

                return (
                  <button
                    key={dateKey}
                    type="button"
                    onClick={() => setSelectedDate(dateKey)}
                    aria-label={`Select ${monthLabel} ${day}`}
                    aria-pressed={isSelected}
                    className={`mx-auto flex h-10 w-10 items-center justify-center rounded-xl text-sm font-medium transition sm:h-12 sm:w-12 ${
                      isSelected
                        ? "bg-teal-600 text-white shadow-sm"
                        : isToday
                          ? "border border-teal-500 bg-teal-50 font-bold text-teal-700"
                          : "text-slate-700 hover:bg-slate-100"
                    }`}
                  >
                    {day}
                  </button>
                )
              })}
            </div>

            <div className="mt-6 flex flex-wrap items-center gap-5 border-t border-slate-100 pt-4">
              <div className="flex items-center gap-2 text-xs text-slate-500">
                <span className="h-2.5 w-2.5 rounded-full bg-teal-600" />
                Selected date
              </div>
              <div className="flex items-center gap-2 text-xs text-slate-500">
                <span className="h-2.5 w-2.5 rounded-full border border-teal-500 bg-teal-50" />
                Today
              </div>
            </div>
          </section>

          <aside className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 className="text-base font-bold text-slate-900">
              Daily Schedule
            </h2>

            <p className="mt-1 text-sm text-slate-500">
              {selectedDate === todayKey
                ? "Today's schedule"
                : "Selected date"}
            </p>

            <div className="mt-6 rounded-xl bg-teal-50 p-4">
              <p className="text-xs font-semibold uppercase tracking-wide text-teal-700">
                Selected date
              </p>
              <p className="mt-1 text-lg font-bold text-teal-900">
                {new Date(
                  year,
                  month,
                  Number(selectedDate.split("-")[2])
                ).toLocaleDateString("en-US", {
                  month: "short",
                  day: "numeric",
                  year: "numeric",
                })}
              </p>
            </div>

            <div className="flex flex-col items-center py-10 text-center">
              <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
                <EmptyCalendarIcon />
              </div>

              <h3 className="mt-4 text-sm font-semibold text-slate-800">
                No schedule data
              </h3>

              <p className="mt-2 max-w-[220px] text-xs leading-5 text-slate-500">
                Appointment data will appear here when the scheduling service
                is connected.
              </p>
            </div>
          </aside>
        </div>

        <div className="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
          <p className="text-sm text-amber-800">
            <span className="font-semibold">Data connection pending:</span>{" "}
            This calendar currently shows dates only. Live appointments will
            be displayed after the appointment API is connected.
          </p>
        </div>
      </div>
    </div>
  )
}
