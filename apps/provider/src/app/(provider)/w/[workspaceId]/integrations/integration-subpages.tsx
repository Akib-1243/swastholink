
"use client"

import { useMemo, useState } from "react"
import type { ReactNode } from "react"

type GlyphName = "server" | "plug" | "arrow" | "refresh" | "shield" | "activity" | "clock" | "check" | "alert" | "search" | "database" | "file" | "settings" | "network"

function Glyph({ name, size = 20 }: { name: GlyphName; size?: number }) {
  const paths: Record<GlyphName, ReactNode> = {
    server: <><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6.5h.01M7 17.5h.01M11 6.5h6M11 17.5h6"/></>,
    plug: <><path d="M9 7V3m6 4V3M7 7h10v4a5 5 0 0 1-10 0V7ZM12 16v5"/></>,
    arrow: <><path d="M5 12h14m-6-6 6 6-6 6"/></>,
    refresh: <><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.8-2L20 12M4 12l2.6 5a7 7 0 0 0 11.8-2"/></>,
    shield: <><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></>,
    activity: <><path d="M3 12h4l3-8 4 16 3-8h4"/></>,
    clock: <><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></>,
    check: <><path d="m5 12 4 4L19 6"/></>,
    alert: <><path d="M10.3 3.9 2.5 18a2 2 0 0 0 1.7 3h15.6a2 2 0 0 0 1.7-3l-7.8-14.1a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/></>,
    search: <><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></>,
    database: <><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></>,
    file: <><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M9 13h6m-6 4h6"/></>,
    settings: <><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.6-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.6 1.4 2.4-1.4 1.1a8 8 0 0 1 0 2Z"/></>,
    network: <><circle cx="12" cy="12" r="3"/><circle cx="5" cy="5" r="2"/><circle cx="19" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/><path d="m7 7 3 3m7-3-3 3m-7 7 3-3m7 3-3-3"/></>,
  }

  return (
    <svg width={size} height={size} viewBox="0 0 24 24" fill="none"
      stroke="currentColor" strokeWidth="1.7" strokeLinecap="round"
      strokeLinejoin="round" aria-hidden="true">
      {paths[name]}
    </svg>
  )
}

function PageHeading({ eyebrow, title, description }: { eyebrow: string; title: string; description: string }) {
  return (
    <header>
      <p className="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-cyan-700">{eyebrow}</p>
      <h1 className="text-3xl font-bold tracking-tight text-slate-950">{title}</h1>
      <p className="mt-2 text-sm text-slate-500">{description}</p>
    </header>
  )
}

function EmptyState({ icon, title, description }: { icon: GlyphName; title: string; description: string }) {
  return (
    <div className="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-5 py-12 text-center">
      <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-indigo-600 shadow-sm">
        <Glyph name={icon} size={29}/>
      </div>
      <h3 className="mt-4 font-bold text-slate-800">{title}</h3>
      <p className="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">{description}</p>
    </div>
  )
}

const systems = [
  { name: "Electronic health records", type: "Clinical", code: "EHR", color: "bg-violet-100 text-violet-700", description: "External patient record platforms" },
  { name: "Laboratory information systems", type: "Diagnostics", code: "LIS", color: "bg-cyan-100 text-cyan-700", description: "Laboratory orders and results" },
  { name: "Imaging systems", type: "Diagnostics", code: "IMG", color: "bg-blue-100 text-blue-700", description: "Diagnostic imaging and reports" },
  { name: "Pharmacy systems", type: "Clinical", code: "RX", color: "bg-emerald-100 text-emerald-700", description: "Prescription and medication workflows" },
  { name: "Billing platforms", type: "Operations", code: "BIL", color: "bg-amber-100 text-amber-700", description: "Billing and financial workflows" },
  { name: "Communication services", type: "Operations", code: "COM", color: "bg-pink-100 text-pink-700", description: "Messaging and notification services" },
]

export function IntegrationSystemsPage() {
  const [filter, setFilter] = useState("All")
  const [search, setSearch] = useState("")
  const [selected, setSelected] = useState<string | null>(null)
  const filters = ["All", "Clinical", "Diagnostics", "Operations"]

  const visible = useMemo(() => systems.filter((item) =>
    (filter === "All" || item.type === filter) &&
    `${item.name} ${item.description}`.toLowerCase().includes(search.toLowerCase())
  ), [filter, search])

  return (
    <main className="min-h-screen bg-[#f5f7fb] p-4 sm:p-7 lg:p-8">
      <div className="mx-auto max-w-[1450px] space-y-7">
        <PageHeading eyebrow="System directory" title="External systems" description="Explore the healthcare and business systems available for workspace connectivity."/>

        <section className="overflow-hidden rounded-3xl bg-[#14213d] p-6 text-white sm:p-8">
          <div className="grid items-center gap-6 md:grid-cols-[1fr_300px]">
            <div>
              <span className="rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-cyan-200">System ecosystem</span>
              <h2 className="mt-5 max-w-lg text-3xl font-bold leading-tight">Bring your healthcare systems into one workspace.</h2>
              <p className="mt-3 max-w-lg text-sm leading-6 text-slate-300">Find the external services that support your clinical and operational workflows.</p>
            </div>
            <svg viewBox="0 0 300 190" className="w-full" fill="none" aria-hidden="true">
              <circle cx="150" cy="95" r="68" stroke="#64748B" strokeOpacity=".4" strokeDasharray="4 6"/>
              <circle cx="150" cy="95" r="43" fill="#273B67" stroke="#818CF8"/>
              <path d="M150 74v42m-21-21h42" stroke="#A5F3FC" strokeWidth="5" strokeLinecap="round"/>
              <path d="M150 52V25M150 138v27M107 95H75m118 0h32M120 65 98 43m74 104 22 22m0-104-22 22m-52 52-22 22" stroke="#67E8F9" strokeWidth="1.6" strokeDasharray="4 4"/>
              {[ [150,20],[150,170],[70,95],[230,95],[95,40],[205,150],[205,40],[95,150] ].map(([x,y],i)=><circle key={i} cx={x} cy={y} r="7" fill={i%2 ? "#818CF8" : "#67E8F9"}/>)}
            </svg>
          </div>
        </section>

        <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div className="flex flex-wrap gap-2">
            {filters.map(item => <button key={item} onClick={() => setFilter(item)} className={`rounded-full px-4 py-2 text-xs font-semibold ${filter === item ? "bg-slate-900 text-white" : "border border-slate-200 bg-white text-slate-500"}`}>{item}</button>)}
          </div>
          <div className="relative">
            <Glyph name="search" size={17}/>
            <input value={search} onChange={e => setSearch(e.target.value)} placeholder="Search systems..." className="mt-2 w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm outline-none focus:border-cyan-400 sm:mt-0 sm:w-64" style={{paddingLeft: "38px"}}/>
          </div>
        </div>

        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
          {visible.map(item => (
            <article key={item.code} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
              <div className="flex items-start justify-between">
                <div className={`flex h-12 w-12 items-center justify-center rounded-2xl text-xs font-black ${item.color}`}>{item.code}</div>
                <span className="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold text-slate-500">{item.type}</span>
              </div>
              <h3 className="mt-5 font-bold text-slate-900">{item.name}</h3>
              <p className="mt-2 min-h-10 text-sm leading-5 text-slate-500">{item.description}</p>
              <button onClick={() => setSelected(item.name)} className="mt-5 flex w-full items-center justify-between border-t border-slate-100 pt-4 text-sm font-semibold text-indigo-700">
                Explore system <Glyph name="arrow" size={17}/>
              </button>
            </article>
          ))}
        </div>

        {visible.length === 0 && <EmptyState icon="search" title="No matching systems" description="Try another search term or choose a different category."/>}

        {selected && (
          <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4" onMouseDown={e => {if(e.target===e.currentTarget)setSelected(null)}}>
            <div role="dialog" aria-modal="true" className="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
              <div className="flex justify-between"><h2 className="text-lg font-bold">{selected}</h2><button onClick={() => setSelected(null)} className="text-slate-400">✕</button></div>
              <p className="mt-3 text-sm leading-6 text-slate-500">Review this system's compatibility, supported data exchange standards and required credentials before configuring a connection.</p>
              <button onClick={() => setSelected(null)} className="mt-6 w-full rounded-xl bg-slate-900 py-3 text-sm font-semibold text-white">Close details</button>
            </div>
          </div>
        )}
      </div>
    </main>
  )
}

export function IntegrationConnectionDetailPage() {
  const [tab, setTab] = useState("overview")
  const [showConfig, setShowConfig] = useState(false)

  return (
    <main className="min-h-screen bg-[#f5f7fb] p-4 sm:p-7 lg:p-8">
      <div className="mx-auto max-w-6xl space-y-6">
        <PageHeading eyebrow="Connection management" title="Connection details" description="Review connection identity, configuration and operational permissions."/>

        <section className="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
          <div className="bg-gradient-to-r from-[#172554] to-[#164e63] p-7 text-white sm:p-9">
            <div className="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
              <div className="flex items-center gap-4">
                <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20"><Glyph name="plug" size={30}/></div>
                <div><p className="text-xs font-semibold uppercase tracking-widest text-cyan-200">Integration connection</p><h2 className="mt-1 text-2xl font-bold">Connection overview</h2><p className="mt-1 text-sm text-slate-300">Connection ID: route parameter</p></div>
              </div>
              <span className="inline-flex items-center gap-2 self-start rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-slate-200"><span className="h-2 w-2 rounded-full bg-slate-400"/> Status unavailable</span>
            </div>
          </div>

          <div className="flex gap-1 overflow-x-auto border-b border-slate-100 px-5">
            {["overview","configuration","permissions","activity"].map(item=><button key={item} onClick={()=>setTab(item)} className={`border-b-2 px-4 py-4 text-xs font-bold capitalize ${tab===item?"border-indigo-600 text-indigo-700":"border-transparent text-slate-400"}`}>{item}</button>)}
          </div>

          <div className="p-5 sm:p-7">
            {tab==="overview" && <div className="grid gap-5 md:grid-cols-2">
              <div className="rounded-2xl bg-slate-50 p-5"><p className="text-xs font-semibold uppercase tracking-wider text-slate-400">Connection identity</p><h3 className="mt-3 font-bold">External service</h3><p className="mt-2 text-sm text-slate-500">The connected system name and provider metadata will appear here.</p></div>
              <div className="rounded-2xl bg-slate-50 p-5"><p className="text-xs font-semibold uppercase tracking-wider text-slate-400">Connection state</p><h3 className="mt-3 font-bold">Not verified</h3><p className="mt-2 text-sm text-slate-500">A backend health check is needed to verify the connection.</p></div>
              <div className="md:col-span-2"><EmptyState icon="network" title="Connection telemetry unavailable" description="Once a connection is registered, its status, last successful exchange and provider information will be displayed here."/></div>
            </div>}
            {tab==="configuration" && <div className="space-y-4"><h3 className="font-bold">Configuration</h3><p className="text-sm text-slate-500">Connection endpoints, authentication method and provider-specific settings.</p><div className="rounded-xl border border-slate-200 p-4 text-sm text-slate-500">No configuration data has been loaded.</div><button onClick={()=>setShowConfig(!showConfig)} className="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">{showConfig?"Hide configuration checklist":"View configuration checklist"}</button>{showConfig&&<div className="rounded-xl bg-indigo-50 p-4 text-sm leading-6 text-indigo-800">1. Confirm provider endpoint. 2. Configure server-side credentials. 3. Define data scopes. 4. Run a connection test.</div>}</div>}
            {tab==="permissions" && <div className="space-y-4"><h3 className="font-bold">Data permissions</h3><p className="text-sm text-slate-500">Review which categories of information this connection may exchange.</p>{["Patient information","Clinical records","Diagnostic results","Documents","Appointment data"].map(x=><div key={x} className="flex justify-between rounded-xl border border-slate-100 p-4 text-sm"><span className="font-medium">{x}</span><span className="text-xs text-slate-400">Not configured</span></div>)}</div>}
            {tab==="activity" && <EmptyState icon="activity" title="No connection activity" description="Connection events and audit records will appear here after the integration service is connected."/>}
          </div>
        </section>
      </div>
    </main>
  )
}

export function IntegrationExchangesPage() {
  const [status, setStatus] = useState("All")
  const [kind, setKind] = useState("All types")

  return (
    <main className="min-h-screen bg-[#f5f7fb] p-4 sm:p-7 lg:p-8">
      <div className="mx-auto max-w-[1450px] space-y-7">
        <PageHeading eyebrow="Data movement" title="Data exchanges" description="Review inbound and outbound data exchange activity across connected systems."/>

        <section className="grid gap-4 md:grid-cols-3">
          {[["Total exchanges","—","database"],["Successful","—","check"],["Needs attention","—","alert"]].map(([label,value,icon])=><div key={label} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div className="flex justify-between text-sm text-slate-500"><span>{label}</span><Glyph name={icon as GlyphName}/></div><div className="mt-4 text-3xl font-bold text-slate-900">{value}</div><p className="mt-1 text-xs text-slate-400">Awaiting exchange records</p></div>)}
        </section>

        <section className="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div><h2 className="text-lg font-bold">Exchange activity</h2><p className="mt-1 text-xs text-slate-400">Filter and inspect data exchange records.</p></div>
            <div className="flex flex-wrap gap-2">
              <select value={status} onChange={e=>setStatus(e.target.value)} className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs"><option>All</option><option>Successful</option><option>Failed</option><option>Pending</option></select>
              <select value={kind} onChange={e=>setKind(e.target.value)} className="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs"><option>All types</option><option>Inbound</option><option>Outbound</option></select>
            </div>
          </div>
          <div className="mt-6 overflow-x-auto">
            <table className="w-full min-w-[650px] text-left text-sm">
              <thead className="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-400"><tr><th className="rounded-l-xl p-4">Exchange</th><th className="p-4">Direction</th><th className="p-4">System</th><th className="p-4">Status</th><th className="rounded-r-xl p-4">Details</th></tr></thead>
              <tbody><tr><td colSpan={5} className="p-5"><EmptyState icon="arrow" title="No exchange records yet" description={`No ${status.toLowerCase()} ${kind.toLowerCase()} exchange records are available.`}/></td></tr></tbody>
            </table>
          </div>
        </section>
        <section className="grid gap-4 md:grid-cols-2">
          <div className="rounded-2xl border border-slate-200 bg-white p-5"><div className="flex items-center gap-3"><span className="rounded-xl bg-cyan-50 p-3 text-cyan-700"><Glyph name="arrow"/></span><div><h3 className="font-bold">Inbound exchange</h3><p className="text-xs text-slate-400">Data received from external systems</p></div></div><p className="mt-4 text-sm leading-6 text-slate-500">Incoming clinical data and external results can be reviewed through the exchange detail workflow.</p></div>
          <div className="rounded-2xl border border-slate-200 bg-white p-5"><div className="flex items-center gap-3"><span className="rounded-xl bg-violet-50 p-3 text-violet-700"><Glyph name="arrow"/></span><div><h3 className="font-bold">Outbound exchange</h3><p className="text-xs text-slate-400">Data sent to external systems</p></div></div><p className="mt-4 text-sm leading-6 text-slate-500">Outgoing records and delivery results can be monitored from this exchange workspace.</p></div>
        </section>
      </div>
    </main>
  )
}

export function IntegrationExchangeDetailPage() {
  const [tab,setTab]=useState("summary")
  return (
    <main className="min-h-screen bg-[#f5f7fb] p-4 sm:p-7 lg:p-8">
      <div className="mx-auto max-w-6xl space-y-6">
        <PageHeading eyebrow="Exchange inspection" title="Exchange details" description="Inspect a single data exchange, its direction, payload summary and processing events."/>

        <section className="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
          <div className="bg-[#102a43] p-6 text-white sm:p-8">
            <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
              <div><p className="text-xs font-bold uppercase tracking-widest text-cyan-300">Exchange record</p><h2 className="mt-2 text-2xl font-bold">Exchange overview</h2><p className="mt-2 text-sm text-slate-300">Exchange ID: route parameter</p></div>
              <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10"><Glyph name="arrow" size={30}/></div>
            </div>
            <div className="mt-7 grid gap-3 sm:grid-cols-3">
              {[["Direction","Not available"],["Processing status","Unknown"],["Created at","Not available"]].map(([a,b])=><div key={a} className="rounded-xl border border-white/10 bg-white/5 p-4"><p className="text-xs text-slate-400">{a}</p><p className="mt-2 text-sm font-semibold">{b}</p></div>)}
            </div>
          </div>
          <div className="flex gap-2 overflow-x-auto border-b border-slate-100 px-5">
            {["summary","payload","events"].map(item=><button key={item} onClick={()=>setTab(item)} className={`border-b-2 px-4 py-4 text-xs font-bold capitalize ${tab===item?"border-cyan-600 text-cyan-700":"border-transparent text-slate-400"}`}>{item}</button>)}
          </div>
          <div className="p-5 sm:p-7">
            {tab==="summary"&&<div className="grid gap-4 sm:grid-cols-2">{["Source system","Destination system","Exchange type","Correlation reference"].map(x=><div key={x} className="rounded-xl border border-slate-100 p-4"><p className="text-xs text-slate-400">{x}</p><p className="mt-2 text-sm font-semibold text-slate-700">Not available</p></div>)}</div>}
            {tab==="payload"&&<EmptyState icon="file" title="Payload not available" description="The exchange payload will be displayed here when the authorized backend record is loaded."/>}
            {tab==="events"&&<EmptyState icon="clock" title="No processing events" description="Validation, delivery and processing events will appear in this timeline."/>}
          </div>
        </section>
      </div>
    </main>
  )
}

export function IntegrationSynchronizationPage() {
  const [range,setRange]=useState("24 hours")
  const [tab,setTab]=useState("overview")

  return (
    <main className="min-h-screen bg-[#f5f7fb] p-4 sm:p-7 lg:p-8">
      <div className="mx-auto max-w-[1450px] space-y-7">
        <PageHeading eyebrow="System reliability" title="Synchronization" description="Monitor data synchronization activity, workflow health and recent sync events."/>

        <section className="relative overflow-hidden rounded-3xl bg-[#111c36] p-6 text-white sm:p-8">
          <div className="pointer-events-none absolute -right-12 -top-24 h-72 w-72 rounded-full border border-white/10"/>
          <div className="relative grid items-center gap-7 md:grid-cols-[1fr_260px]">
            <div><span className="text-xs font-bold uppercase tracking-widest text-cyan-300">Synchronization center</span><h2 className="mt-4 text-3xl font-bold">Keep every system in sync.</h2><p className="mt-3 max-w-lg text-sm leading-6 text-slate-300">Monitor synchronization health and inspect recent updates across your connected services.</p></div>
            <div className="flex justify-center">
              <svg viewBox="0 0 240 180" className="w-full max-w-[240px]" fill="none" aria-hidden="true">
                <circle cx="120" cy="90" r="68" stroke="#64748B" strokeDasharray="4 5" />
                <circle cx="120" cy="90" r="43" fill="#243B67" stroke="#67E8F9" />
                <path d="M96 87a25 25 0 0 1 42-17l6 6m0-13v13h-13M144 93a25 25 0 0 1-42 17l-6-6m0 13v-13h13" stroke="#A5F3FC" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round"/>
                <circle cx="120" cy="90" r="4" fill="white"/>
              </svg>
            </div>
          </div>
        </section>

        <div className="grid gap-4 sm:grid-cols-3">
          {[["Sync operations","—","refresh"],["Successful syncs","—","check"],["Failed syncs","—","alert"]].map(([label,value,icon])=><div key={label} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div className="flex justify-between text-sm text-slate-500"><span>{label}</span><Glyph name={icon as GlyphName}/></div><div className="mt-4 text-3xl font-bold">{value}</div><p className="mt-1 text-xs text-slate-400">No live sync metrics loaded</p></div>)}
        </div>

        <section className="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div><h2 className="text-lg font-bold">Synchronization activity</h2><p className="mt-1 text-xs text-slate-400">Review sync health and event history.</p></div>
            <select value={range} onChange={e=>setRange(e.target.value)} className="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold"><option>24 hours</option><option>7 days</option><option>30 days</option></select>
          </div>
          <div className="mt-6 flex gap-2 border-b border-slate-100">
            {["overview","timeline"].map(item=><button key={item} onClick={()=>setTab(item)} className={`border-b-2 px-4 py-3 text-xs font-bold capitalize ${tab===item?"border-indigo-600 text-indigo-700":"border-transparent text-slate-400"}`}>{item}</button>)}
          </div>
          {tab==="overview"&&<div className="mt-6 grid gap-5 md:grid-cols-2">
            <div className="rounded-2xl bg-slate-50 p-5"><div className="flex items-center gap-2 text-sm font-bold"><Glyph name="activity"/> Sync health</div><div className="mt-4 text-2xl font-bold">Unknown</div><p className="mt-2 text-xs leading-5 text-slate-500">Health status requires live synchronization telemetry.</p></div>
            <div className="rounded-2xl bg-slate-50 p-5"><div className="flex items-center gap-2 text-sm font-bold"><Glyph name="clock"/> Last synchronization</div><div className="mt-4 text-2xl font-bold">—</div><p className="mt-2 text-xs leading-5 text-slate-500">Last sync timestamp will be available after the service is connected.</p></div>
            <div className="md:col-span-2"><EmptyState icon="refresh" title={`No sync activity in selected range`} description={`Synchronization records for the last ${range.toLowerCase()} will appear here.`}/></div>
          </div>}
          {tab==="timeline"&&<div className="mt-6"><EmptyState icon="clock" title="Synchronization timeline is empty" description="Scheduled runs, completed updates, retries and errors will be shown in chronological order."/></div>}
        </section>

        <section className="rounded-2xl border border-indigo-100 bg-indigo-50/70 p-5">
          <div className="flex items-start gap-3"><span className="rounded-xl bg-white p-2 text-indigo-600"><Glyph name="shield"/></span><div><h3 className="text-sm font-bold text-indigo-950">Synchronization safeguards</h3><p className="mt-1 text-xs leading-5 text-indigo-800">Use server-side validation, retry policies, audit trails and permission checks when implementing synchronization jobs.</p></div></div>
        </section>
      </div>
    </main>
  )
}
