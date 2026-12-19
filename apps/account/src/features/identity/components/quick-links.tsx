import { icons, type IconName } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/lib/routes"

const links: readonly { label: string; description: string; href: string; icon: IconName }[] = [
  { label: "Profile", description: "Name, email and phone", href: routes.account.profile, icon: "user" },
  { label: "Password", description: "Change your password", href: routes.security.password, icon: "lock" },
  { label: "Privacy", description: "Who can see your records", href: routes.account.privacy, icon: "shield" },
  { label: "Notifications", description: "Your messages from SwasthoLink", href: routes.account.notifications, icon: "bell" },
  { label: "Organizations", description: "Hospitals and clinics you belong to", href: routes.account.organizations, icon: "building" },
  { label: "Activity", description: "Recent sign-ins and changes", href: routes.security.activity, icon: "history" },
]

/** The account pages people open most, as tiles. */
export function QuickLinks() {
  return (
    <section aria-labelledby="quick-links" className="space-y-3">
      <h2 id="quick-links" className="text-lg font-semibold">Manage your account</h2>
      <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        {links.map((link) => {
          const Icon = icons[link.icon]
          return (
            <li key={link.href}>
              <Link
                href={link.href}
                className="flex h-full items-center gap-3 rounded-xl border bg-card p-4 shadow-sm ui-feedback hover:border-primary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
              >
                <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                  <Icon className="size-5" aria-hidden="true" />
                </span>
                <span className="min-w-0">
                  <span className="block font-medium">{link.label}</span>
                  <span className="block text-sm text-muted-foreground">{link.description}</span>
                </span>
              </Link>
            </li>
          )
        })}
      </ul>
    </section>
  )
}
