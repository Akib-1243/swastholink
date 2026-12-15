"use client"

import type { ReactNode } from "react"
import Link from "next/link"
import { useParams, usePathname } from "next/navigation"
import { ClinicalIcon } from "@/components/clinical/clinical-icons"

const items = [
  { label: "Allergies", path: "allergies", icon: "allergy" as const },
  { label: "Diagnoses", path: "diagnoses", icon: "diagnosis" as const },
  { label: "Encounters", path: "encounters", icon: "encounter" as const },
  { label: "Clinical Notes", path: "notes", icon: "note" as const },
  { label: "Observations", path: "observations", icon: "vitals" as const },
]

export default function ClinicalLayout({ children }: { children: ReactNode }) {
  const params = useParams<{ workspaceId: string }>()
  const pathname = usePathname()
  const base = `/w/${params.workspaceId}/clinical`

  return (
    <div className="min-h-full px-4 py-6 sm:px-6 lg:px-8">
      <div className="mb-6 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
        <div className="flex flex-col justify-between gap-3 px-2 pb-3 sm:flex-row sm:items-center">
          <div>
            <p className="text-xs font-bold tracking-[0.16em] text-teal-700 uppercase">
              Care workspace
            </p>
            <p className="mt-1 text-sm font-semibold text-slate-800">
              Clinical management
            </p>
          </div>
          <div className="flex items-center gap-2 text-xs text-slate-400">
            <ClinicalIcon name="shield" size={15} />
            Clinical records
          </div>
        </div>

        <nav className="flex gap-1 overflow-x-auto border-t border-slate-100 pt-3">
          {items.map((item) => {
            const href = `${base}/${item.path}`
            const active =
              pathname === href ||
              (item.path === "encounters" &&
                pathname.startsWith(`${base}/encounters/`))

            return (
              <Link
                key={item.path}
                href={href}
                className={`inline-flex shrink-0 items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-medium transition ${
                  active
                    ? "bg-teal-700 text-white shadow-sm"
                    : "text-slate-500 hover:bg-slate-100 hover:text-slate-800"
                }`}
              >
                <ClinicalIcon name={item.icon} size={17} />
                {item.label}
              </Link>
            )
          })}
        </nav>
      </div>

      <div className="mx-auto w-full max-w-[1500px]">{children}</div>
    </div>
  )
}
