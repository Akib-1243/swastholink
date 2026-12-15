
"use client"

import Link from "next/link"
import { useParams } from "next/navigation"

function Icon({
  name,
  size = 20,
}: {
  name: "calendar" | "clock" | "user" | "file" | "arrow" | "check" | "close" | "message" | "location"
  size?: number
}) {
  const paths = {
    calendar: (
      <>
        <rect x="3" y="5" width="18" height="16" rx="2" />
        <path d="M16 3v4M8 3v4M3 10h18" />
      </>
    ),
    clock: (
      <>
        <circle cx="12" cy="12" r="9" />
        <path d="M12 7v5l3 2" />
      </>
    ),
    user: (
      <>
        <circle cx="12" cy="8" r="4" />
        <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
      </>
    ),
    file: (
      <>
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
        <path d="M14 2v6h6M8 13h8M8 17h6" />
      </>
    ),
    arrow: <path d="m15 18-6-6 6-6" />,
    check: <path d="m5 12 4 4L19 6" />,
    close: <path d="m18 6-12 12M6 6l12 12" />,
    message: (
      <>
        <path d="M21 11.5a8.5 8.5 0 0 1-12.8 7.3L3 20l1.2-4.2A8.5 8.5 0 1 1 21 11.5Z" />
        <path d="M8 11h8M8 14h5" />
      </>
    ),
    location: (
      <>
        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
        <circle cx="12" cy="10" r="2.5" />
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

function InfoCard({
  icon,
  label,
  value,
}: {
  icon: "calendar" | "clock" | "location"
  label: string
  value: string
}) {
  return (
    <div className="rounded-xl border border-slate-200 bg-white p-4">
      <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
        <Icon name={icon} />
      </div>
      <p className="mt-3 text-xs font-medium text-slate-500">{label}</p>
      <p className="mt-1 text-sm font-semibold text-slate-800">{value}</p>
    </div>
  )
}

export default function AppointmentDetailsPage() {
  const params = useParams<{ appointmentId: string }>()
  const appointmentId = params.appointmentId

  return (
    <div className="px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-6xl space-y-6">
        <Link
          href="../upcoming"
          className="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-teal-700"
        >
          <Icon name="arrow" size={17} />
          Back to appointments
        </Link>

        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <div className="mb-2 flex items-center gap-2 text-sm text-slate-500">
              <Icon name="calendar" size={17} />
              <span>Appointments / Details</span>
            </div>

            <h2 className="text-2xl font-bold text-slate-900 sm:text-3xl">
              Appointment Details
            </h2>

            <p className="mt-2 text-sm text-slate-500">
              Review appointment information and visit details.
            </p>
          </div>

          <span className="w-fit rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
            Data not connected
          </span>
        </div>

        <div className="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
          <div className="space-y-6">
            <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
              <div className="flex items-center gap-3 border-b border-slate-100 pb-5">
                <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                  <Icon name="user" size={24} />
                </div>
                <div>
                  <h3 className="font-bold text-slate-900">
                    Patient information
                  </h3>
                  <p className="text-xs text-slate-500">
                    Patient profile details
                  </p>
                </div>
              </div>

              <div className="grid gap-5 py-5 sm:grid-cols-2">
                <div>
                  <p className="text-xs text-slate-400">Patient name</p>
                  <p className="mt-1 text-sm font-semibold text-slate-700">
                    Not available
                  </p>
                </div>
                <div>
                  <p className="text-xs text-slate-400">Patient ID</p>
                  <p className="mt-1 break-all text-sm font-semibold text-slate-700">
                    Not available
                  </p>
                </div>
                <div>
                  <p className="text-xs text-slate-400">Contact information</p>
                  <p className="mt-1 text-sm font-semibold text-slate-700">
                    Not available
                  </p>
                </div>
                <div>
                  <p className="text-xs text-slate-400">Appointment reference</p>
                  <p className="mt-1 break-all text-sm font-semibold text-slate-700">
                    {appointmentId}
                  </p>
                </div>
              </div>
            </section>

            <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
              <div className="flex items-center gap-3 border-b border-slate-100 pb-5">
                <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                  <Icon name="calendar" />
                </div>
                <div>
                  <h3 className="font-bold text-slate-900">
                    Visit information
                  </h3>
                  <p className="text-xs text-slate-500">
                    Schedule and appointment details
                  </p>
                </div>
              </div>

              <div className="grid gap-4 pt-5 sm:grid-cols-2">
                <InfoCard
                  icon="calendar"
                  label="Appointment date"
                  value="Not scheduled"
                />
                <InfoCard
                  icon="clock"
                  label="Appointment time"
                  value="Not scheduled"
                />
                <InfoCard
                  icon="location"
                  label="Visit location"
                  value="Not available"
                />
                <InfoCard
                  icon="clock"
                  label="Duration"
                  value="Not available"
                />
              </div>
            </section>

            <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
              <div className="flex items-center gap-3">
                <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                  <Icon name="file" />
                </div>
                <div>
                  <h3 className="font-bold text-slate-900">
                    Visit notes
                  </h3>
                  <p className="text-xs text-slate-500">
                    Clinical notes and instructions
                  </p>
                </div>
              </div>

              <div className="mt-5 rounded-xl border border-dashed border-slate-200 bg-slate-50 p-5 text-center">
                <p className="text-sm font-medium text-slate-600">
                  No visit notes available
                </p>
                <p className="mt-1 text-xs text-slate-400">
                  Notes will appear here when connected to the clinical records service.
                </p>
              </div>
            </section>
          </div>

          <aside className="space-y-5">
            <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <h3 className="font-bold text-slate-900">
                Appointment status
              </h3>

              <div className="mt-4 rounded-xl bg-slate-50 p-4">
                <span className="rounded-full bg-slate-200 px-3 py-1 text-xs font-semibold text-slate-600">
                  Unknown
                </span>
                <p className="mt-3 text-xs leading-5 text-slate-500">
                  The actual status will appear after the appointment service is connected.
                </p>
              </div>
            </section>

            <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <h3 className="font-bold text-slate-900">
                Quick actions
              </h3>

              <div className="mt-4 space-y-3">
                <button
                  type="button"
                  disabled
                  className="flex w-full items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-3 text-sm font-semibold text-white opacity-50"
                  title="Requires appointment API"
                >
                  <Icon name="check" size={17} />
                  Confirm appointment
                </button>

                <button
                  type="button"
                  disabled
                  className="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-600 opacity-50"
                  title="Requires appointment API"
                >
                  <Icon name="close" size={17} />
                  Cancel appointment
                </button>

                <button
                  type="button"
                  disabled
                  className="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 opacity-50"
                  title="Requires messaging service"
                >
                  <Icon name="message" size={17} />
                  Contact patient
                </button>
              </div>

              <p className="mt-4 text-xs leading-5 text-slate-400">
                Actions will become available after authentication, permissions and backend integration are ready.
              </p>
            </section>
          </aside>
        </div>

        <div className="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-800">
          <strong>Integration pending:</strong> This is an appointment details UI preview. Patient details, visit records and status are not loaded from the backend.
        </div>
      </div>
    </div>
  )
}
