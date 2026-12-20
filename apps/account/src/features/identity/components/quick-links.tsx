import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { icons, type IconName } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/lib/routes"

const links: readonly {
  label: string
  description: string
  href: string
  icon: IconName
}[] = [
  {
    label: "Profile",
    description: "Name, email and phone",
    href: routes.account.profile,
    icon: "user",
  },
  {
    label: "Password",
    description: "Change your password",
    href: routes.security.password,
    icon: "lock",
  },
  {
    label: "Privacy",
    description: "Who can see your records",
    href: routes.account.privacy,
    icon: "shield",
  },
  {
    label: "Notifications",
    description: "Your messages from SwasthoLink",
    href: routes.account.notifications,
    icon: "bell",
  },
  {
    label: "Organizations",
    description: "Hospitals and clinics you belong to",
    href: routes.account.organizations,
    icon: "building",
  },
  {
    label: "Activity",
    description: "Recent sign-ins and changes",
    href: routes.security.activity,
    icon: "history",
  },
]

/** The account pages people open most, as borderless tiles that fade in sequence. */
export function QuickLinks() {
  return (
    <section aria-labelledby="quick-links" className="space-y-4">
      <h2 id="quick-links" className="text-xl font-semibold tracking-tight">
        Manage your account
      </h2>
      <MotionList className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        {links.map((link) => {
          const Icon = icons[link.icon]
          return (
            <MotionItem key={link.href} className="h-full">
              <Link
                href={link.href}
                className="group flex h-full items-center gap-4 rounded-3xl bg-card p-4 shadow-sm shadow-foreground/5 transition ui-feedback duration-300 outline-none hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 focus-visible:outline-2 focus-visible:outline-ring motion-reduce:transition-none"
              >
                <span className="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-primary/20 to-primary/5 text-primary transition-transform group-hover:scale-105">
                  <Icon className="size-5" aria-hidden="true" />
                </span>
                <span className="min-w-0">
                  <span className="block font-semibold">{link.label}</span>
                  <span className="block text-sm text-muted-foreground">
                    {link.description}
                  </span>
                </span>
              </Link>
            </MotionItem>
          )
        })}
      </MotionList>
    </section>
  )
}
