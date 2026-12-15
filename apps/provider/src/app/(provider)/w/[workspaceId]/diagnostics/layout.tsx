"use client"

import type { ReactNode } from "react"
import Link from "next/link"
import { useParams, usePathname } from "next/navigation"
import { CareIcon } from "@/components/clinical/care-icons"

const navItems = [
  { label: "Orders", path: "orders", icon: "tube" as const },
  { label: "Reports", path: "reports", icon: "report" as const },
  { label: "Results", path: "results", icon: "activity" as const },
]

export default function DiagnosticsLayout({
  children,
}: {
  children: ReactNode
}) {
  const params = useParams<{ workspaceId: string }>()
  const pathname = usePathname()
  const base = `/w/${params.workspaceId}/diagnostics`

  return (
    <div className="min-h-full px-4 py-6 sm:px-6 lg:px-8">
      <div className="mb-6 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
        <div className="flex items-center justify-between gap-3 px-2 pb-3">
          <div>
            <p className="text-xs font-bold tracking-[.16em] text-cyan-700 uppercase">
              Clinical services
            </p>
            <p className="mt-1 text-sm font-semibold text-slate-800">
              Diagnostics workspace
            </p>
          </div>
          <div className="flex items-center gap-2 text-xs text-slate-400">
            <CareIcon name="microscope" size={16} />
            Diagnostic records
          </div>
        </div>

        <nav className="flex gap-1 overflow-x-auto border-t border-slate-100 pt-3">
          {navItems.map((item) => {
            const href = `${base}/${item.path}`
            const active = pathname === href || pathname.startsWith(`${href}/`)

            return (
              <Link
                key={item.path}
                href={href}
                className={`inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition ${
                  active
                    ? "bg-cyan-800 text-white shadow-sm"
                    : "text-slate-500 hover:bg-slate-100 hover:text-slate-800"
                }`}
              >
                <CareIcon name={item.icon} size={17} />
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
