"use client"

import { useMemo, useState } from "react"

type DocIconName = "folder" | "file" | "pdf" | "image" | "sheet" | "shield" | "search" | "upload" | "grid" | "clock"

function DocIcon({
  name,
  size = 20,
  className = "",
}: {
  name: DocIconName
  size?: number
  className?: string
}) {
  const common = {
    width: size,
    height: size,
    viewBox: "0 0 24 24",
    fill: "none",
    stroke: "currentColor",
    strokeWidth: 1.7,
    strokeLinecap: "round" as const,
    strokeLinejoin: "round" as const,
    className,
    "aria-hidden": true as const,
  }

  const paths: Record<DocIconName, React.ReactNode> = {
    folder: <><path d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5z" /><path d="M3.5 10h17" /></>,
    file: <><path d="M7 3.5h7l5 5v12H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z" /><path d="M14 3.5v5h5M9 13h6M9 16.5h6" /></>,
    pdf: <><path d="M7 3.5h7l5 5v12H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z" /><path d="M14 3.5v5h5M8.5 15h2a1.5 1.5 0 0 0 0-3h-2v5M14 17v-5h1.5a2.5 2.5 0 0 1 0 5H14Z" /></>,
    image: <><rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="8.5" cy="9" r="1.5" /><path d="m21 15-5-5L5 20" /></>,
    sheet: <><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M4 9h16M4 15h16M10 9v12M15 9v12" /></>,
    shield: <><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" /><path d="m9 12 2 2 4-4" /></>,
    search: <><circle cx="10.8" cy="10.8" r="6.8" /><path d="m16 16 4.5 4.5" /></>,
    upload: <><path d="M12 16V4m-4 4 4-4 4 4" /><path d="M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4" /></>,
    grid: <><rect x="3" y="3" width="8" height="8" rx="1.5" /><rect x="13" y="3" width="8" height="8" rx="1.5" /><rect x="3" y="13" width="8" height="8" rx="1.5" /><rect x="13" y="13" width="8" height="8" rx="1.5" /></>,
    clock: <><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></>,
  }

  return <svg {...common}>{paths[name]}</svg>
}

const folders = [
  { name: "All documents", icon: "grid" as const },
  { name: "Clinical records", icon: "folder" as const },
  { name: "Prescriptions", icon: "folder" as const },
  { name: "Lab reports", icon: "folder" as const },
  { name: "Consent forms", icon: "folder" as const },
  { name: "Administrative", icon: "folder" as const },
]

export default function DocumentsPage() {
  const [activeFolder, setActiveFolder] = useState("All documents")
  const [search, setSearch] = useState("")
  const [view, setView] = useState<"list" | "grid">("list")
  const [showUpload, setShowUpload] = useState(false)

  const visibleFolders = useMemo(
    () => folders.filter((folder) => folder.name.toLowerCase().includes(search.toLowerCase())),
    [search],
  )

  return (
    <main className="min-h-screen bg-[#f6f8fc] p-4 text-slate-900 sm:p-6 lg:p-8">
      <div className="mx-auto max-w-[1500px] space-y-6">
        <div className="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
          <div>
            <div className="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
              <span className="h-1.5 w-1.5 rounded-full bg-indigo-500" />
              Workspace library
            </div>
            <h1 className="text-3xl font-bold tracking-tight text-slate-950">Documents</h1>
            <p className="mt-1.5 text-sm text-slate-500">Organize clinical files, reports, forms and practice documents.</p>
          </div>
          <button
            type="button"
            onClick={() => setShowUpload((value) => !value)}
            className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"
          >
            <DocIcon name="upload" size={17} />
            Add document
          </button>
        </div>

        <div className="grid gap-4 sm:grid-cols-3">
          <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-sm font-medium text-slate-500">Total documents</span>
              <span className="rounded-xl bg-indigo-50 p-2.5 text-indigo-600"><DocIcon name="file" /></span>
            </div>
            <div className="mt-4 text-3xl font-bold tracking-tight">—</div>
            <p className="mt-1 text-xs text-slate-400">No document count available</p>
          </div>
          <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-sm font-medium text-slate-500">Storage used</span>
              <span className="rounded-xl bg-sky-50 p-2.5 text-sky-600"><DocIcon name="folder" /></span>
            </div>
            <div className="mt-4 text-3xl font-bold tracking-tight">—</div>
            <p className="mt-1 text-xs text-slate-400">Storage information unavailable</p>
          </div>
          <div className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div className="flex items-center justify-between">
              <span className="text-sm font-medium text-slate-500">Secure workspace</span>
              <span className="rounded-xl bg-emerald-50 p-2.5 text-emerald-600"><DocIcon name="shield" /></span>
            </div>
            <div className="mt-4 text-xl font-bold tracking-tight">Access controlled</div>
            <p className="mt-1 text-xs text-slate-400">Document access should follow workspace permissions</p>
          </div>
        </div>

        {showUpload && (
          <section className="rounded-2xl border border-indigo-200 bg-indigo-50/60 p-5">
            <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
              <div>
                <h2 className="font-semibold text-slate-900">Add a document</h2>
                <p className="mt-1 text-sm text-slate-500">Choose a file upload when document storage is connected.</p>
              </div>
              <button type="button" onClick={() => setShowUpload(false)} className="self-start rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 sm:self-auto">Close</button>
            </div>
            <div className="mt-4 flex flex-col items-center rounded-xl border-2 border-dashed border-indigo-200 bg-white px-5 py-8 text-center">
              <span className="rounded-2xl bg-indigo-50 p-4 text-indigo-600"><DocIcon name="upload" size={25} /></span>
              <p className="mt-3 text-sm font-semibold text-slate-800">Document upload will appear here</p>
              <p className="mt-1 max-w-md text-xs leading-5 text-slate-500">Connect the document storage API to enable secure file selection, upload progress and metadata.</p>
            </div>
          </section>
        )}

        <div className="grid gap-5 lg:grid-cols-[250px_minmax(0,1fr)]">
          <aside className="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div className="mb-4 flex items-center justify-between px-2">
              <h2 className="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Library</h2>
              <DocIcon name="folder" size={17} className="text-slate-400" />
            </div>
            <div className="space-y-1">
              {folders.map((folder) => {
                const active = activeFolder === folder.name
                return (
                  <button
                    key={folder.name}
                    type="button"
                    onClick={() => setActiveFolder(folder.name)}
                    className={`flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-medium transition ${active ? "bg-indigo-50 text-indigo-700" : "text-slate-600 hover:bg-slate-50"}`}
                  >
                    <DocIcon name={folder.icon} size={17} />
                    <span className="flex-1">{folder.name}</span>
                    {active && <span className="h-1.5 w-1.5 rounded-full bg-indigo-600" />}
                  </button>
                )
              })}
            </div>
            <div className="mt-7 rounded-xl bg-slate-50 p-4">
              <div className="flex items-center gap-2 text-slate-700">
                <DocIcon name="shield" size={17} />
                <span className="text-xs font-semibold">Privacy first</span>
              </div>
              <p className="mt-2 text-xs leading-5 text-slate-500">Sensitive files should only be visible to authorized workspace members.</p>
            </div>
          </aside>

          <section className="min-w-0 rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div className="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
              <div>
                <h2 className="text-lg font-bold text-slate-900">{activeFolder}</h2>
                <p className="mt-1 text-xs text-slate-400">Browse and manage workspace files</p>
              </div>
              <div className="flex flex-col gap-2 sm:flex-row">
                <div className="relative">
                  <DocIcon name="search" size={17} className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                  <input
                    value={search}
                    onChange={(event) => setSearch(event.target.value)}
                    placeholder="Search folders..."
                    className="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-sm outline-none transition focus:border-indigo-300 focus:bg-white sm:w-52"
                  />
                </div>
                <div className="flex rounded-xl border border-slate-200 p-1">
                  <button type="button" onClick={() => setView("list")} aria-label="List view" className={`rounded-lg p-2 ${view === "list" ? "bg-indigo-50 text-indigo-700" : "text-slate-400"}`}><DocIcon name="file" size={16} /></button>
                  <button type="button" onClick={() => setView("grid")} aria-label="Grid view" className={`rounded-lg p-2 ${view === "grid" ? "bg-indigo-50 text-indigo-700" : "text-slate-400"}`}><DocIcon name="grid" size={16} /></button>
                </div>
              </div>
            </div>

            <div className="p-5">
              {search && (
                <div className="mb-4 flex flex-wrap gap-2">
                  {visibleFolders.map((folder) => (
                    <button key={folder.name} type="button" onClick={() => setActiveFolder(folder.name)} className="rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">{folder.name}</button>
                  ))}
                  {visibleFolders.length === 0 && <span className="text-xs text-slate-400">No matching folders.</span>}
                </div>
              )}

              <div className={`rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-5 py-12 text-center ${view === "grid" ? "min-h-[300px]" : ""}`}>
                <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-indigo-500 shadow-sm ring-1 ring-slate-100">
                  <svg width="34" height="34" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                    <path d="M9 7.5h14l8 8v17H9a3 3 0 0 1-3-3v-19a3 3 0 0 1 3-3Z" stroke="currentColor" strokeWidth="1.6" />
                    <path d="M23 7.5v8h8M13 23h14M13 28h9" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
                    <circle cx="29.5" cy="29.5" r="6.5" fill="#EEF2FF" stroke="#818CF8" strokeWidth="1.4" />
                    <path d="M29.5 26.5v6m-3-3h6" stroke="#6366F1" strokeWidth="1.4" strokeLinecap="round" />
                  </svg>
                </div>
                <h3 className="mt-5 text-base font-bold text-slate-800">Your document library is ready</h3>
                <p className="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Documents will appear here when they are added to this workspace. Use folders to keep clinical and administrative files organized.</p>
                <button type="button" onClick={() => setShowUpload(true)} className="mt-5 inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50">
                  <DocIcon name="upload" size={16} />
                  Add your first document
                </button>
              </div>
              <div className="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                <span>Showing documents in {activeFolder.toLowerCase()}</span>
                <span className="inline-flex items-center gap-1.5"><DocIcon name="clock" size={13} /> Updated when storage is connected</span>
              </div>
            </div>
          </section>
        </div>
      </div>
    </main>
  )
}
