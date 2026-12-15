
"use client"

import { useState, type ReactNode } from "react"

type Section =
  | "general"
  | "notifications"
  | "security"
  | "appearance"
  | "regional"

type IconName =
  | "settings"
  | "bell"
  | "shield"
  | "palette"
  | "globe"
  | "user"
  | "check"
  | "moon"
  | "sun"
  | "lock"
  | "mail"
  | "smartphone"
  | "monitor"
  | "clock"
  | "calendar"
  | "chevron"
  | "key"
  | "eye"

function Icon({
  name,
  size = 19,
}: {
  name: IconName
  size?: number
}) {
  const paths: Record<IconName, ReactNode> = {
    calendar: (<><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></>),
    settings: <><circle cx="12" cy="12" r="3" /><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.6-1.4-2.4 1.4-1.1a8 8 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.6 1.4 2.4-1.4 1.1a8 8 0 0 1 0 1.7Z" /></>,
    bell: <><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" /><path d="M10 21h4" /></>,
    shield: <><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" /><path d="m9 12 2 2 4-4" /></>,
    palette: <><circle cx="13.5" cy="6.5" r=".5" /><circle cx="17.5" cy="10.5" r=".5" /><circle cx="8.5" cy="7.5" r=".5" /><circle cx="6.5" cy="12.5" r=".5" /><path d="M12 22a10 10 0 1 1 10-10c0 2-1.5 3-3 3h-2a2 2 0 0 0-2 2c0 1.5-1 5-3 5Z" /></>,
    globe: <><circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18" /></>,
    user: <><circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" /></>,
    check: <path d="m5 12 4 4L19 6" />,
    moon: <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z" />,
    sun: <><circle cx="12" cy="12" r="4" /><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></>,
    lock: <><rect x="4" y="10" width="16" height="11" rx="2" /><path d="M8 10V7a4 4 0 1 1 8 0v3" /></>,
    mail: <><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" /></>,
    smartphone: <><rect x="6" y="2" width="12" height="20" rx="2" /><path d="M11 18h2" /></>,
    monitor: <><rect x="2" y="3" width="20" height="14" rx="2" /><path d="M8 21h8m-4-4v4" /></>,
    clock: <><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></>,
    chevron: <path d="m9 18 6-6-6-6" />,
    key: <><circle cx="8" cy="15" r="4" /><path d="m11 12 9-9m-3 3 3 3m-6 0 3 3" /></>,
    eye: <><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" /><circle cx="12" cy="12" r="3" /></>,
  }

  return (
    <svg width={size} height={size} viewBox="0 0 24 24" fill="none"
      stroke="currentColor" strokeWidth="1.7"
      strokeLinecap="round" strokeLinejoin="round">
      {paths[name]}
    </svg>
  )
}

function Toggle({
  checked,
  onChange,
}: {
  checked: boolean
  onChange: (value: boolean) => void
}) {
  return (
    <button
      type="button"
      role="switch"
      aria-checked={checked}
      onClick={() => onChange(!checked)}
      className={`relative h-6 w-11 shrink-0 rounded-full transition-colors ${
        checked ? "bg-[#286078]" : "bg-slate-200 dark:bg-slate-700"
      }`}
    >
      <span className={`absolute top-1 h-4 w-4 rounded-full bg-white shadow-sm transition-all ${
        checked ? "left-6" : "left-1"
      }`} />
    </button>
  )
}

function SettingRow({
  icon,
  title,
  description,
  children,
}: {
  icon: IconName
  title: string
  description: string
  children: ReactNode
}) {
  return (
    <div className="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 py-5 last:border-0 dark:border-slate-800">
      <div className="flex min-w-0 items-start gap-3">
        <div className="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
          <Icon name={icon} size={19} />
        </div>
        <div>
          <p className="text-sm font-semibold text-slate-800 dark:text-slate-200">{title}</p>
          <p className="mt-1 max-w-md text-sm leading-5 text-slate-500 dark:text-slate-400">{description}</p>
        </div>
      </div>
      {children}
    </div>
  )
}

export default function SettingsPage() {
  const [active, setActive] = useState<Section>("general")
  const [emailAlerts, setEmailAlerts] = useState(true)
  const [appointmentAlerts, setAppointmentAlerts] = useState(true)
  const [securityAlerts, setSecurityAlerts] = useState(true)
  const [productUpdates, setProductUpdates] = useState(false)
  const [twoFactor, setTwoFactor] = useState(false)
  const [sessionAlerts, setSessionAlerts] = useState(true)
  const [theme, setTheme] = useState("system")
  const [language, setLanguage] = useState("English")
  const [timezone, setTimezone] = useState("Asia/Dhaka")
  const [dateFormat, setDateFormat] = useState("DD MMM YYYY")

  const sections: {
    id: Section
    label: string
    icon: IconName
    group: string
  }[] = [
    { id: "general", label: "General", icon: "settings", group: "PREFERENCES" },
    { id: "notifications", label: "Notifications", icon: "bell", group: "PREFERENCES" },
    { id: "appearance", label: "Appearance", icon: "palette", group: "PREFERENCES" },
    { id: "security", label: "Security & privacy", icon: "shield", group: "ACCOUNT" },
    { id: "regional", label: "Language & region", icon: "globe", group: "ACCOUNT" },
  ]

  const groups = ["PREFERENCES", "ACCOUNT"]

  return (
    <div
      className={`min-h-screen transition-colors duration-300 ${
        theme === "dark"
          ? "dark bg-slate-950 text-slate-100"
          : "bg-[#f5f7f9] text-slate-900"
      }`}
    >
      <div className="mx-auto max-w-[1450px] px-5 py-8 sm:px-8">
        <div className="mb-8">
          <div className="mb-3 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">
            <Icon name="settings" size={15} />
            WORKSPACE CONFIGURATION
          </div>
          <div className="flex flex-wrap items-end justify-between gap-4">
            <div>
              <h1 className="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl dark:text-white">
                Settings
              </h1>
              <p className="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Manage your preferences, security and workspace experience.
              </p>
            </div>
            <div className="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
              <span className="h-2 w-2 rounded-full bg-emerald-500" />
              Settings center
            </div>
          </div>
        </div>

        <div className="grid gap-6 lg:grid-cols-[250px_minmax(0,1fr)]">
          <aside className="h-fit rounded-2xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div className="px-3 py-4">
              <div className="flex items-center gap-3">
                <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-[#18394f] text-white">
                  <Icon name="user" size={21} />
                </div>
                <div>
                  <p className="text-sm font-semibold text-slate-800 dark:text-slate-200">Your workspace</p>
                  <p className="text-xs text-slate-400">Configuration</p>
                </div>
              </div>
            </div>

            {groups.map((group) => (
              <div key={group} className="mb-3">
                <p className="px-3 pb-2 pt-3 text-[10px] font-bold tracking-[0.16em] text-slate-400">
                  {group}
                </p>
                {sections.filter((item) => item.group === group).map((item) => (
                  <button
                    key={item.id}
                    onClick={() => setActive(item.id)}
                    className={`mb-1 flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left text-sm font-medium transition ${
                      active === item.id
                        ? "bg-[#eaf1f4] text-[#18394f] dark:bg-slate-800 dark:text-cyan-200"
                        : "text-slate-500 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
                    }`}
                  >
                    <Icon name={item.icon} size={18} />
                    {item.label}
                    {active === item.id && (
                      <span className="ml-auto h-1.5 w-1.5 rounded-full bg-[#286078]" />
                    )}
                  </button>
                ))}
              </div>
            ))}
          </aside>

          <main className="min-w-0">
            {active === "general" && (
              <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div className="border-b border-slate-100 p-6 sm:p-8 dark:border-slate-800">
                  <div className="flex items-center gap-3">
                    <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eaf1f4] text-[#286078] dark:bg-slate-800 dark:text-cyan-300">
                      <Icon name="settings" size={22} />
                    </div>
                    <div>
                      <h2 className="text-lg font-semibold text-slate-900 dark:text-white">General preferences</h2>
                      <p className="text-sm text-slate-500 dark:text-slate-400">Your default workspace behavior.</p>
                    </div>
                  </div>
                </div>
                <div className="px-6 sm:px-8">
                  <SettingRow icon="user" title="Account preferences" description="Manage the personal details associated with your account.">
                    <span className="text-xs text-slate-400">Managed by account</span>
                  </SettingRow>
                  <SettingRow icon="bell" title="Default notifications" description="Choose which workspace events should notify you.">
                    <button onClick={() => setActive("notifications")} className="text-sm font-semibold text-[#286078]">Configure <Icon name="chevron" size={14} /></button>
                  </SettingRow>
                  <SettingRow icon="shield" title="Security preferences" description="Review account protection and session settings.">
                    <button onClick={() => setActive("security")} className="text-sm font-semibold text-[#286078]">Review <Icon name="chevron" size={14} /></button>
                  </SettingRow>
                  <SettingRow icon="globe" title="Regional preferences" description="Set language, timezone and date display format.">
                    <button onClick={() => setActive("regional")} className="text-sm font-semibold text-[#286078]">Configure <Icon name="chevron" size={14} /></button>
                  </SettingRow>
                </div>
              </section>
            )}

            {active === "notifications" && (
              <section className="rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div className="border-b border-slate-100 p-6 sm:p-8 dark:border-slate-800">
                  <div className="flex items-center gap-3">
                    <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300">
                      <Icon name="bell" size={22} />
                    </div>
                    <div>
                      <h2 className="text-lg font-semibold text-slate-900 dark:text-white">Notification preferences</h2>
                      <p className="text-sm text-slate-500 dark:text-slate-400">Choose what you want to hear about.</p>
                    </div>
                  </div>
                </div>
                <div className="px-6 sm:px-8">
                  <div className="py-5">
                    <p className="mb-1 text-xs font-bold tracking-wider text-slate-400">EMAIL NOTIFICATIONS</p>
                    <SettingRow icon="mail" title="Email notifications" description="Receive workspace updates through email.">
                      <Toggle checked={emailAlerts} onChange={setEmailAlerts} />
                    </SettingRow>
                    <SettingRow icon="calendar" title="Appointment activity" description="Updates about appointment requests and schedule changes.">
                      <Toggle checked={appointmentAlerts} onChange={setAppointmentAlerts} />
                    </SettingRow>
                    <SettingRow icon="shield" title="Security alerts" description="Notifications about important account security events.">
                      <Toggle checked={securityAlerts} onChange={setSecurityAlerts} />
                    </SettingRow>
                  </div>
                  <div className="border-t border-slate-100 py-5 dark:border-slate-800">
                    <p className="mb-1 text-xs font-bold tracking-wider text-slate-400">PRODUCT UPDATES</p>
                    <SettingRow icon="mail" title="Product announcements" description="Occasional updates about new features and improvements.">
                      <Toggle checked={productUpdates} onChange={setProductUpdates} />
                    </SettingRow>
                  </div>
                </div>
              </section>
            )}

            {active === "security" && (
              <section className="rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div className="border-b border-slate-100 p-6 sm:p-8 dark:border-slate-800">
                  <div className="flex items-center gap-3">
                    <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                      <Icon name="shield" size={22} />
                    </div>
                    <div>
                      <h2 className="text-lg font-semibold text-slate-900 dark:text-white">Security & privacy</h2>
                      <p className="text-sm text-slate-500 dark:text-slate-400">Review your account protection preferences.</p>
                    </div>
                  </div>
                </div>
                <div className="p-6 sm:p-8">
                  <div className="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950">
                    <div className="flex items-start gap-3">
                      <Icon name="lock" size={22} />
                      <div>
                        <p className="text-sm font-semibold text-slate-800 dark:text-slate-200">Account security overview</p>
                        <p className="mt-1 text-sm leading-5 text-slate-500 dark:text-slate-400">Your authentication and session controls depend on the connected identity service.</p>
                      </div>
                    </div>
                  </div>
                  <SettingRow icon="key" title="Two-factor authentication" description="Add an additional verification step when signing in.">
                    <Toggle checked={twoFactor} onChange={setTwoFactor} />
                  </SettingRow>
                  <SettingRow icon="smartphone" title="New session alerts" description="Get notified when a new device signs in.">
                    <Toggle checked={sessionAlerts} onChange={setSessionAlerts} />
                  </SettingRow>
                  <SettingRow icon="eye" title="Privacy controls" description="Review how your account information is displayed.">
                    <span className="text-xs text-slate-400">Identity service required</span>
                  </SettingRow>
                  <div className="mt-6 rounded-xl border border-dashed border-slate-300 p-4 dark:border-slate-700">
                    <p className="text-sm font-semibold text-slate-700 dark:text-slate-200">Active sessions</p>
                    <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">Session information is not currently available.</p>
                  </div>
                </div>
              </section>
            )}

            {active === "appearance" && (
              <section className="rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div className="border-b border-slate-100 p-6 sm:p-8 dark:border-slate-800">
                  <div className="flex items-center gap-3">
                    <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700 dark:bg-violet-950 dark:text-violet-300">
                      <Icon name="palette" size={22} />
                    </div>
                    <div>
                      <h2 className="text-lg font-semibold text-slate-900 dark:text-white">Appearance</h2>
                      <p className="text-sm text-slate-500 dark:text-slate-400">Personalize the look of your workspace.</p>
                    </div>
                  </div>
                </div>
                <div className="p-6 sm:p-8">
                  <h3 className="text-sm font-semibold text-slate-800 dark:text-slate-200">Color theme</h3>
                  <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">Choose how the interface should appear.</p>
                  <div className="mt-5 grid gap-4 sm:grid-cols-3">
                    {[
                      { id: "light", label: "Light", icon: "sun" as const, bg: "bg-white" },
                      { id: "dark", label: "Dark", icon: "moon" as const, bg: "bg-slate-900" },
                      { id: "system", label: "System", icon: "monitor" as const, bg: "bg-gradient-to-r from-white to-slate-800" },
                    ].map((item) => (
                      <button key={item.id} onClick={() => setTheme(item.id)} className={`rounded-2xl border-2 p-3 text-left transition ${theme === item.id ? "border-[#286078] bg-[#f3f7f9] dark:bg-slate-800" : "border-slate-200 hover:border-slate-300 dark:border-slate-700 dark:hover:border-slate-600"}`}>
                        <div className={`flex h-24 items-center justify-center rounded-xl ${item.bg}`}>
                          <Icon name={item.icon} size={28} />
                        </div>
                        <div className="mt-3 flex items-center justify-between">
                          <span className="text-sm font-semibold text-slate-800 dark:text-slate-200">{item.label}</span>
                          {theme === item.id && <span className="text-[#286078]"><Icon name="check" size={17} /></span>}
                        </div>
                      </button>
                    ))}
                  </div>
                  <div className="mt-7 border-t border-slate-100 pt-6 dark:border-slate-800">
                    <SettingRow icon="monitor" title="Interface density" description="Use the standard workspace spacing.">
                      <span className="text-xs text-slate-400">Standard</span>
                    </SettingRow>
                  </div>
                </div>
              </section>
            )}

            {active === "regional" && (
              <section className="rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div className="border-b border-slate-100 p-6 sm:p-8 dark:border-slate-800">
                  <div className="flex items-center gap-3">
                    <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700 dark:bg-sky-950 dark:text-sky-300">
                      <Icon name="globe" size={22} />
                    </div>
                    <div>
                      <h2 className="text-lg font-semibold text-slate-900 dark:text-white">Language & region</h2>
                      <p className="text-sm text-slate-500 dark:text-slate-400">Configure regional display preferences.</p>
                    </div>
                  </div>
                </div>
                <div className="space-y-6 p-6 sm:p-8">
                  <label className="block">
                    <span className="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Display language</span>
                    <select value={language} onChange={(e) => setLanguage(e.target.value)} className="w-full max-w-lg rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                      <option>English</option>
                      <option>বাংলা</option>
                    </select>
                    <span className="mt-2 block text-xs text-slate-400">This selection currently updates this settings panel only.</span>
                  </label>
                  <label className="block">
                    <span className="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Timezone</span>
                    <select value={timezone} onChange={(e) => setTimezone(e.target.value)} className="w-full max-w-lg rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                      <option value="Asia/Dhaka">Asia/Dhaka (UTC+06:00)</option>
                      <option value="Asia/Kolkata">Asia/Kolkata (UTC+05:30)</option>
                      <option value="UTC">UTC</option>
                      <option value="Europe/London">Europe/London</option>
                      <option value="America/New_York">America/New_York</option>
                    </select>
                  </label>
                  <label className="block">
                    <span className="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Date format</span>
                    <select value={dateFormat} onChange={(e) => setDateFormat(e.target.value)} className="w-full max-w-lg rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-400 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                      <option>DD MMM YYYY</option>
                      <option>MM/DD/YYYY</option>
                      <option>YYYY-MM-DD</option>
                    </select>
                  </label>
                  <div className="rounded-xl bg-slate-50 p-4 dark:bg-slate-950">
                    <p className="text-xs font-semibold uppercase tracking-wider text-slate-400">Preview</p>
                    <p className="mt-2 text-sm font-medium text-slate-800 dark:text-slate-200">{dateFormat === "DD MMM YYYY" ? "16 Dec 2026" : dateFormat === "MM/DD/YYYY" ? "12/16/2026" : "2026-12-16"}</p>
                    <p className="mt-1 text-xs text-slate-500 dark:text-slate-400">{timezone}</p>
                  </div>
                </div>
              </section>
            )}

            <div className="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 dark:border-slate-800 dark:bg-slate-900">
              <p className="text-xs text-slate-400">Your selections are currently held in this page session.</p>
              <button onClick={() => window.alert("Settings UI is interactive. Persisting preferences requires the settings API.")} className="rounded-xl bg-[#17384f] px-5 py-3 text-sm font-semibold text-white hover:bg-[#244d68]">
                Save preferences
              </button>
            </div>
          </main>
        </div>
      </div>
    </div>
  )
}
