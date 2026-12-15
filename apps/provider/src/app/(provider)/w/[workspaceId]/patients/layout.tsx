
"use client"

import type { ReactNode } from "react"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { PatientIcon } from "@/components/patients/patient-icons"

const items = [
  { label: "Directory", path: "directory", icon: "users" },
  { label: "Search", path: "search", icon: "search" },
  { label: "Registration", path: "registration", icon: "plus" },
  { label: "Requests", path: "requests", icon: "file" },
  { label: "Connect", path: "connect", icon: "link" },
] as const

export default function PatientsLayout({ children }: { children: ReactNode }) {
  const pathname = usePathname()
  const base = pathname.split("/patients")[0] + "/patients"

  return (
    <div className="min-h-screen bg-slate-50/70">
      <div className="border-b border-slate-200 bg-white px-4 py-6 sm:px-6 lg:px-8">
        <div className="mx-auto max-w-7xl">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
              <p className="text-xs font-bold uppercase tracking-[0.16em] text-teal-700">Provider workspace</p>
              <h1 className="mt-2 text-2xl font-bold tracking-tight text-slate-950">Patients</h1>
              <p className="mt-1 text-sm text-slate-500">Patient records, clinical information and care coordination.</p>
            </div>
            <Link href={`${base}/registration`} className="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-3 text-sm font-bold text-white shadow-sm hover:bg-teal-800">
              <PatientIcon name="plus" size={17}/> New patient
            </Link>
          </div>

          <nav className="mt-6 flex gap-2 overflow-x-auto pb-1">
            {items.map((item) => {
              const href = `${base}/${item.path}`
              const active = pathname === href

              return (
                <Link
                  key={item.path}
                  href={href}
                  aria-current={active ? "page" : undefined}
                  className={`inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold transition ${
                    active
                      ? "bg-teal-50 text-teal-800 ring-1 ring-teal-100"
                      : "text-slate-500 hover:bg-slate-100 hover:text-slate-900"
                  }`}
                >
                  <PatientIcon name={item.icon} size={17}/>
                  {item.label}
                </Link>
              )
            })}
          </nav>
        </div>
      </div>

      <main className="mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">
        {children}
      </main>
    </div>
  )
}
