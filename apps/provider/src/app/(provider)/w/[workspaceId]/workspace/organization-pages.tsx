
"use client"

import Link from "next/link"
import { useParams } from "next/navigation"
import { useState, type ReactNode } from "react"

type OrgIconName =
  | "building"
  | "users"
  | "map"
  | "settings"
  | "arrow"
  | "search"
  | "plus"
  | "edit"
  | "mail"
  | "phone"
  | "globe"
  | "pin"
  | "shield"
  | "clock"
  | "check"
  | "file"
  | "chevron"

function OrgIcon({
  name,
  size = 20,
}: {
  name: OrgIconName
  size?: number
}) {
  const paths: Record<OrgIconName, ReactNode> = {
    building: <>
      <rect x="3" y="3" width="18" height="18" rx="2" />
      <path d="M9 21V9h6v12M7 7h.01M12 7h.01M17 7h.01M7 12h.01M17 12h.01" />
    </>,
    users: <>
      <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
      <circle cx="10" cy="7" r="4" />
      <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
    </>,
    map: <>
      <path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z" />
      <path d="M9 3v15m6-12v15" />
    </>,
    settings: <>
      <circle cx="12" cy="12" r="3" />
      <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.6-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.6 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2z" />
    </>,
    arrow: <path d="M5 12h14m-7-7 7 7-7 7" />,
    search: <>
      <circle cx="11" cy="11" r="7" />
      <path d="m20 20-4-4" />
    </>,
    plus: <path d="M12 5v14m-7-7h14" />,
    edit: <>
      <path d="m16 4 4 4L9 19l-5 1 1-5z" />
      <path d="m14 6 4 4" />
    </>,
    mail: <>
      <rect x="3" y="5" width="18" height="14" rx="2" />
      <path d="m3 7 9 6 9-6" />
    </>,
    phone: <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.8L7.7 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 1.8-.6l3 .5a2 2 0 0 1 2.2 2.5z" />,
    globe: <>
      <circle cx="12" cy="12" r="10" />
      <path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20" />
    </>,
    pin: <>
      <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z" />
      <circle cx="12" cy="10" r="2.5" />
    </>,
    shield: <>
      <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
      <path d="m9 12 2 2 4-4" />
    </>,
    clock: <>
      <circle cx="12" cy="12" r="9" />
      <path d="M12 7v5l3 2" />
    </>,
    check: <path d="m5 12 4 4L19 6" />,
    file: <>
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
      <path d="M14 2v6h6M8 13h8M8 17h8" />
    </>,
    chevron: <path d="m9 18 6-6-6-6" />,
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

function useOrganizationLinks() {
  const { workspaceId } = useParams<{ workspaceId: string }>()
  const base = `/w/${workspaceId}/workspace`

  return {
    base,
    profile: `${base}/profile`,
    locations: `${base}/locations`,
    members: `${base}/members`,
  }
}

function OrgHeading({
  eyebrow,
  title,
  description,
}: {
  eyebrow: string
  title: string
  description: string
}) {
  return (
    <div>
      <p className="text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-600">
        {eyebrow}
      </p>
      <h1 className="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
        {title}
      </h1>
      <p className="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
        {description}
      </p>
    </div>
  )
}

function OrgEmptyState({
  icon,
  title,
  description,
}: {
  icon: OrgIconName
  title: string
  description: string
}) {
  return (
    <div className="flex min-h-[220px] flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-9 text-center">
      <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-indigo-500 shadow-sm ring-1 ring-slate-100">
        <OrgIcon name={icon} size={25} />
      </div>
      <h3 className="mt-4 text-sm font-bold text-slate-800">{title}</h3>
      <p className="mt-1 max-w-sm text-xs leading-5 text-slate-500">
        {description}
      </p>
    </div>
  )
}

function OrgNavigation() {
  const links = useOrganizationLinks()

  const items = [
    { label: "Overview", href: links.base, icon: "building" as const },
    { label: "Organization Profile", href: links.profile, icon: "file" as const },
    { label: "Locations", href: links.locations, icon: "map" as const },
    { label: "Members & Staff", href: links.members, icon: "users" as const },
  ]

  return (
    <nav className="flex flex-wrap gap-2">
      {items.map((item) => (
        <Link
          key={item.label}
          href={item.href}
          className="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
        >
          <OrgIcon name={item.icon} size={16} />
          {item.label}
        </Link>
      ))}
    </nav>
  )
}

export function OrganizationOverviewPage() {
  const links = useOrganizationLinks()

  const modules = [
    {
      title: "Organization Profile",
      description: "Manage organization identity, contact information and address.",
      icon: "building" as const,
      href: links.profile,
      color: "bg-violet-50 text-violet-600",
    },
    {
      title: "Locations & Branches",
      description: "Review and manage the locations associated with this workspace.",
      icon: "map" as const,
      href: links.locations,
      color: "bg-sky-50 text-sky-600",
    },
    {
      title: "Members & Staff",
      description: "Review organization membership and staff access.",
      icon: "users" as const,
      href: links.members,
      color: "bg-emerald-50 text-emerald-600",
    },
  ]

  return (
    <div className="min-h-screen bg-[#f6f8fc] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-7">
        <div className="relative overflow-hidden rounded-[28px] bg-[#142044] p-6 text-white shadow-xl shadow-indigo-950/10 sm:p-9">
          <div className="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full border border-white/10" />
          <div className="pointer-events-none absolute -right-4 -top-12 h-56 w-56 rounded-full border border-white/10" />
          <div className="relative grid items-center gap-8 lg:grid-cols-[1.2fr_0.8fr]">
            <div>
              <span className="inline-flex items-center gap-2 rounded-full border border-indigo-200/20 bg-indigo-200/10 px-3 py-1.5 text-xs font-semibold text-indigo-100">
                <OrgIcon name="building" size={15} />
                Organization workspace
              </span>
              <h1 className="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">
                Organization
                <span className="block text-indigo-300">management center.</span>
              </h1>
              <p className="mt-4 max-w-lg text-sm leading-6 text-slate-300">
                Manage organization information, locations, and team
                membership from one central workspace.
              </p>
              <Link
                href={links.profile}
                className="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#17244b] shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50"
              >
                Manage organization profile
                <OrgIcon name="arrow" size={17} />
              </Link>
            </div>

            <div className="flex justify-center">
              <svg viewBox="0 0 320 230" className="w-full max-w-sm" fill="none">
                <circle cx="160" cy="112" r="94" stroke="#A5B4FC" strokeOpacity=".2" strokeDasharray="5 7" />
                <circle cx="160" cy="112" r="72" stroke="#A5B4FC" strokeOpacity=".2" />
                <rect x="88" y="65" width="144" height="112" rx="13" fill="#FFFFFF" fillOpacity=".08" stroke="#C7D2FE" strokeOpacity=".7" strokeWidth="2" />
                <path d="M105 65V48h110v17" stroke="#C7D2FE" strokeWidth="2" />
                <path d="M146 48V35h28v13" stroke="#C7D2FE" strokeWidth="2" />
                <path d="M118 91h84M118 111h84M118 131h84" stroke="#C7D2FE" strokeOpacity=".75" strokeWidth="3" strokeLinecap="round" />
                <rect x="143" y="147" width="34" height="30" rx="4" fill="#818CF8" fillOpacity=".35" stroke="#C7D2FE" />
                <circle cx="160" cy="35" r="7" fill="#A5B4FC" />
                <circle cx="75" cy="100" r="8" fill="#67E8F9" />
                <circle cx="245" cy="100" r="8" fill="#A5B4FC" />
                <circle cx="160" cy="195" r="8" fill="#6EE7B7" />
                <path d="M75 100h13m144 0h13m-85 77v10" stroke="#A5B4FC" strokeWidth="2" strokeLinecap="round" />
              </svg>
            </div>
          </div>
        </div>

        <OrgNavigation />

        <div>
          <OrgHeading
            eyebrow="Organization structure"
            title="Manage your organization"
            description="Choose an area to review and manage organization information."
          />
          <div className="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            {modules.map((module) => (
              <Link
                key={module.title}
                href={module.href}
                className="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg"
              >
                <div className="flex items-center justify-between">
                  <div className={`flex h-12 w-12 items-center justify-center rounded-xl ${module.color}`}>
                    <OrgIcon name={module.icon} size={22} />
                  </div>
                  <span className="text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-600">
                    <OrgIcon name="arrow" />
                  </span>
                </div>
                <h2 className="mt-5 text-base font-bold text-slate-900">
                  {module.title}
                </h2>
                <p className="mt-2 min-h-[44px] text-xs leading-5 text-slate-500">
                  {module.description}
                </p>
                <div className="mt-5 border-t border-slate-100 pt-3 text-xs font-bold text-indigo-600">
                  Open section →
                </div>
              </Link>
            ))}
          </div>
        </div>

        <div className="grid gap-5 lg:grid-cols-[1fr_1fr]">
          <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div className="flex items-center gap-3">
              <div className="rounded-xl bg-indigo-50 p-2.5 text-indigo-600">
                <OrgIcon name="shield" size={20} />
              </div>
              <div>
                <h3 className="text-sm font-bold text-slate-800">Organization access</h3>
                <p className="text-xs text-slate-400">Membership and permissions</p>
              </div>
            </div>
            <div className="mt-5">
              <OrgEmptyState
                icon="users"
                title="No member overview available"
                description="Organization membership information will appear here when available."
              />
            </div>
          </div>

          <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div className="flex items-center gap-3">
              <div className="rounded-xl bg-sky-50 p-2.5 text-sky-600">
                <OrgIcon name="map" size={20} />
              </div>
              <div>
                <h3 className="text-sm font-bold text-slate-800">Locations overview</h3>
                <p className="text-xs text-slate-400">Branches and facilities</p>
              </div>
            </div>
            <div className="mt-5">
              <OrgEmptyState
                icon="pin"
                title="No locations available"
                description="Your registered organization locations will appear here."
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}

export function OrganizationProfilePage() {
  const links = useOrganizationLinks()
  const [organizationName, setOrganizationName] = useState("")
  const [organizationType, setOrganizationType] = useState("")
  const [email, setEmail] = useState("")
  const [phone, setPhone] = useState("")
  const [website, setWebsite] = useState("")
  const [address, setAddress] = useState("")
  const [city, setCity] = useState("")
  const [country, setCountry] = useState("")

  return (
    <div className="min-h-screen bg-[#f6f8fc] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-6xl space-y-6">
        <OrgHeading
          eyebrow="Organization identity"
          title="Organization Profile"
          description="Manage the identity and contact details associated with your healthcare organization."
        />
        <OrgNavigation />

        <div className="grid gap-6 lg:grid-cols-[280px_1fr]">
          <aside className="space-y-4">
            <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/20">
                <OrgIcon name="building" size={30} />
              </div>
              <h2 className="mt-4 text-base font-bold text-slate-900">
                Organization identity
              </h2>
              <p className="mt-2 text-xs leading-5 text-slate-500">
                Your organization details help identify the workspace across
                provider operations.
              </p>
              <div className="mt-5 border-t border-slate-100 pt-4">
                <div className="flex items-center gap-2 text-xs text-slate-500">
                  <OrgIcon name="shield" size={15} />
                  Organization information
                </div>
              </div>
            </div>
            <div className="rounded-2xl border border-indigo-100 bg-indigo-50/70 p-4">
              <div className="flex items-center gap-2 text-indigo-700">
                <OrgIcon name="file" size={17} />
                <span className="text-xs font-bold">Profile checklist</span>
              </div>
              <p className="mt-2 text-xs leading-5 text-indigo-700/70">
                Add the organization name, type, and contact details to
                complete the profile.
              </p>
            </div>
          </aside>

          <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div className="border-b border-slate-100 pb-5">
              <h2 className="text-lg font-bold text-slate-900">
                General information
              </h2>
              <p className="mt-1 text-xs text-slate-500">
                Enter the basic details for this organization.
              </p>
            </div>

            <form
              className="mt-6 space-y-6"
              onSubmit={(event) => {
                event.preventDefault()
                alert("Profile form is ready for backend integration. No information has been saved.")
              }}
            >
              <div className="grid gap-5 sm:grid-cols-2">
                <label className="space-y-2">
                  <span className="text-xs font-semibold text-slate-700">Organization name</span>
                  <input
                    value={organizationName}
                    onChange={(event) => setOrganizationName(event.target.value)}
                    placeholder="Enter organization name"
                    className="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-400 focus:ring-4 focus:ring-indigo-50"
                  />
                </label>
                <label className="space-y-2">
                  <span className="text-xs font-semibold text-slate-700">Organization type</span>
                  <select
                    value={organizationType}
                    onChange={(event) => setOrganizationType(event.target.value)}
                    className="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-400"
                  >
                    <option value="">Select organization type</option>
                    <option value="clinic">Clinic</option>
                    <option value="hospital">Hospital</option>
                    <option value="diagnostic">Diagnostic center</option>
                    <option value="healthcare">Healthcare organization</option>
                    <option value="other">Other</option>
                  </select>
                </label>
                <label className="space-y-2">
                  <span className="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <OrgIcon name="mail" size={14} /> Contact email
                  </span>
                  <input
                    type="email"
                    value={email}
                    onChange={(event) => setEmail(event.target.value)}
                    placeholder="organization@example.com"
                    className="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-400"
                  />
                </label>
                <label className="space-y-2">
                  <span className="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <OrgIcon name="phone" size={14} /> Contact phone
                  </span>
                  <input
                    value={phone}
                    onChange={(event) => setPhone(event.target.value)}
                    placeholder="Enter contact number"
                    className="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-400"
                  />
                </label>
                <label className="space-y-2 sm:col-span-2">
                  <span className="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <OrgIcon name="globe" size={14} /> Website
                  </span>
                  <input
                    value={website}
                    onChange={(event) => setWebsite(event.target.value)}
                    placeholder="https://example.com"
                    className="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-400"
                  />
                </label>
              </div>

              <div className="border-t border-slate-100 pt-6">
                <h3 className="text-sm font-bold text-slate-900">Address information</h3>
                <p className="mt-1 text-xs text-slate-500">
                  Enter the primary organization address.
                </p>
                <div className="mt-5 grid gap-5 sm:grid-cols-2">
                  <label className="space-y-2 sm:col-span-2">
                    <span className="text-xs font-semibold text-slate-700">Street address</span>
                    <input
                      value={address}
                      onChange={(event) => setAddress(event.target.value)}
                      placeholder="Street, building, floor"
                      className="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-400"
                    />
                  </label>
                  <label className="space-y-2">
                    <span className="text-xs font-semibold text-slate-700">City</span>
                    <input
                      value={city}
                      onChange={(event) => setCity(event.target.value)}
                      placeholder="Enter city"
                      className="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-400"
                    />
                  </label>
                  <label className="space-y-2">
                    <span className="text-xs font-semibold text-slate-700">Country</span>
                    <input
                      value={country}
                      onChange={(event) => setCountry(event.target.value)}
                      placeholder="Enter country"
                      className="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-400"
                    />
                  </label>
                </div>
              </div>

              <div className="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                <Link href={links.base} className="text-sm font-semibold text-slate-500 hover:text-indigo-600">
                  Cancel
                </Link>
                <button
                  type="submit"
                  className="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"
                >
                  <OrgIcon name="check" size={16} />
                  Save profile
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  )
}

export function OrganizationLocationsPage() {
  const [search, setSearch] = useState("")

  return (
    <div className="min-h-screen bg-[#f6f8fc] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-6">
        <OrgHeading
          eyebrow="Organization structure"
          title="Locations & Branches"
          description="Manage the physical locations associated with your healthcare organization."
        />
        <OrgNavigation />

        <div className="rounded-3xl bg-gradient-to-r from-[#17254b] to-[#354b83] p-6 text-white sm:p-8">
          <div className="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
              <p className="text-xs font-semibold uppercase tracking-[0.15em] text-indigo-200">
                Location management
              </p>
              <h2 className="mt-2 text-2xl font-bold">Your organization, across locations.</h2>
              <p className="mt-2 max-w-lg text-sm leading-6 text-indigo-100/75">
                Keep branch addresses and facility information organized in one place.
              </p>
            </div>
            <div className="flex h-24 w-24 items-center justify-center self-start rounded-2xl border border-white/15 bg-white/10 sm:self-center">
              <svg viewBox="0 0 100 100" className="h-20 w-20" fill="none">
                <path d="M50 88s29-27 29-51a29 29 0 1 0-58 0c0 24 29 51 29 51z" stroke="#C7D2FE" strokeWidth="2.5" />
                <circle cx="50" cy="37" r="11" stroke="#6EE7B7" strokeWidth="3" />
                <path d="M50 26v-9m-9 20h18" stroke="#C7D2FE" strokeWidth="2" strokeLinecap="round" />
              </svg>
            </div>
          </div>
        </div>

        <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
          <div className="relative w-full sm:max-w-sm">
            <span className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
              <OrgIcon name="search" size={17} />
            </span>
            <input
              value={search}
              onChange={(event) => setSearch(event.target.value)}
              placeholder="Search locations..."
              className="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm outline-none focus:border-indigo-400"
            />
          </div>
          <button
            type="button"
            onClick={() => alert("Location creation requires the organization locations API.")}
            className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-700"
          >
            <OrgIcon name="plus" size={17} />
            Add location
          </button>
        </div>

        <div className="grid gap-4 sm:grid-cols-3">
          {[
            { label: "Total locations", value: "—", icon: "map" as const },
            { label: "Active branches", value: "—", icon: "check" as const },
            { label: "Location coverage", value: "—", icon: "pin" as const },
          ].map((item) => (
            <div key={item.label} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <div className="flex items-center justify-between">
                <span className="text-xs font-semibold text-slate-500">{item.label}</span>
                <span className="rounded-xl bg-indigo-50 p-2 text-indigo-600">
                  <OrgIcon name={item.icon} size={18} />
                </span>
              </div>
              <p className="mt-3 text-2xl font-bold text-slate-900">{item.value}</p>
            </div>
          ))}
        </div>

        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
          <div className="mb-5 flex items-center justify-between gap-3">
            <div>
              <h2 className="text-base font-bold text-slate-900">Location directory</h2>
              <p className="mt-1 text-xs text-slate-500">
                Search and review organization locations.
              </p>
            </div>
            <span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
              No records loaded
            </span>
          </div>
          <OrgEmptyState
            icon="map"
            title={search ? "No matching locations" : "No locations registered"}
            description={
              search
                ? "No location records match your search."
                : "When locations are registered for this organization, they will appear here with their addresses and status."
            }
          />
        </div>
      </div>
    </div>
  )
}

export function OrganizationMembersPage() {
  const [search, setSearch] = useState("")
  const [role, setRole] = useState("all")

  return (
    <div className="min-h-screen bg-[#f6f8fc] px-4 py-6 sm:px-6 lg:px-8">
      <div className="mx-auto max-w-7xl space-y-6">
        <OrgHeading
          eyebrow="People & access"
          title="Members & Staff"
          description="Review organization membership, staff roles, and access structure."
        />
        <OrgNavigation />

        <div className="relative overflow-hidden rounded-3xl bg-[#142044] p-6 text-white sm:p-8">
          <div className="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border border-white/10" />
          <div className="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
              <div className="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-indigo-200">
                <OrgIcon name="users" size={16} />
                Team administration
              </div>
              <h2 className="mt-3 text-2xl font-bold">People make healthcare work.</h2>
              <p className="mt-2 max-w-lg text-sm leading-6 text-slate-300">
                Organize staff membership and review how team access is structured.
              </p>
            </div>
            <div className="flex h-24 w-24 items-center justify-center self-start rounded-2xl border border-white/15 bg-white/10 sm:self-center">
              <svg viewBox="0 0 100 100" className="h-20 w-20" fill="none">
                <circle cx="50" cy="30" r="13" stroke="#C7D2FE" strokeWidth="2.5" />
                <circle cx="22" cy="44" r="9" stroke="#A5B4FC" strokeWidth="2.5" />
                <circle cx="78" cy="44" r="9" stroke="#A5B4FC" strokeWidth="2.5" />
                <path d="M27 83v-8a23 23 0 0 1 46 0v8H27z" stroke="#6EE7B7" strokeWidth="2.5" />
                <path d="M5 80v-5a17 17 0 0 1 16-17m74 22v-5a17 17 0 0 0-16-17" stroke="#C7D2FE" strokeWidth="2.5" />
              </svg>
            </div>
          </div>
        </div>

        <div className="grid gap-4 sm:grid-cols-3">
          {[
            { label: "Total members", icon: "users" as const },
            { label: "Active staff", icon: "check" as const },
            { label: "Assigned roles", icon: "shield" as const },
          ].map((item) => (
            <div key={item.label} className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <div className="flex items-center justify-between">
                <p className="text-xs font-semibold text-slate-500">{item.label}</p>
                <span className="rounded-xl bg-indigo-50 p-2 text-indigo-600">
                  <OrgIcon name={item.icon} size={18} />
                </span>
              </div>
              <p className="mt-3 text-2xl font-bold text-slate-900">—</p>
              <p className="mt-1 text-[11px] text-slate-400">Awaiting membership data</p>
            </div>
          ))}
        </div>

        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
              <h2 className="text-base font-bold text-slate-900">Member directory</h2>
              <p className="mt-1 text-xs text-slate-500">
                Search and filter organization members.
              </p>
            </div>
            <button
              type="button"
              onClick={() => alert("Inviting members requires the organization membership API.")}
              className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-700"
            >
              <OrgIcon name="plus" size={17} />
              Invite member
            </button>
          </div>

          <div className="mt-5 grid gap-3 sm:grid-cols-[1fr_190px]">
            <div className="relative">
              <span className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                <OrgIcon name="search" size={17} />
              </span>
              <input
                value={search}
                onChange={(event) => setSearch(event.target.value)}
                placeholder="Search by member name or email"
                className="w-full rounded-xl border border-slate-200 py-3 pl-10 pr-4 text-sm outline-none focus:border-indigo-400"
              />
            </div>
            <select
              value={role}
              onChange={(event) => setRole(event.target.value)}
              className="rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-600 outline-none focus:border-indigo-400"
            >
              <option value="all">All roles</option>
              <option value="admin">Administrator</option>
              <option value="provider">Provider</option>
              <option value="staff">Staff</option>
            </select>
          </div>

          <div className="mt-5">
            <OrgEmptyState
              icon="users"
              title="No members to display"
              description={
                search || role !== "all"
                  ? "No member records match the selected search or role filter."
                  : "When organization members are available, their names, roles, and membership status will appear here."
              }
            />
          </div>
        </div>
      </div>
    </div>
  )
}
