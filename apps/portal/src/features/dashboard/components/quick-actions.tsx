import { icons, type IconName } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"

const actions: readonly {
  label: string
  description: string
  href: string
  icon: IconName
}[] = [
  { label: "Book a visit", description: "Doctors and open times", href: routes.appointments.book, icon: "calendar" },
  { label: "Lab reports", description: "Results and values", href: routes.health.labReports, icon: "flask" },
  { label: "Prescriptions", description: "Your medicines", href: routes.health.prescriptions, icon: "pill" },
  { label: "Pay bills", description: "Invoices and receipts", href: routes.billing.index, icon: "wallet" },
  { label: "Documents", description: "Upload and share", href: routes.documents.index, icon: "file" },
  { label: "Emergency", description: "Get help fast", href: routes.emergency.index, icon: "emergency" },
]

/** Shortcuts to the things patients do most. */
export function QuickActions() {
  return (
    <nav aria-label="Quick actions">
      <ul className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
        {actions.map((action) => {
          const Icon = icons[action.icon]
          const urgent = action.icon === "emergency"
          return (
            <li key={action.href}>
              <Link
                href={action.href}
                className="group flex h-full flex-col gap-3 rounded-xl border bg-card p-4 transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-sm focus-visible:outline-2 focus-visible:outline-ring"
              >
                <span
                  className={
                    urgent
                      ? "flex size-10 items-center justify-center rounded-lg bg-destructive/10 text-destructive"
                      : "flex size-10 items-center justify-center rounded-lg bg-primary/10 text-primary"
                  }
                >
                  <Icon className="size-5" aria-hidden="true" />
                </span>
                <span>
                  <span className="block text-sm font-medium">{action.label}</span>
                  <span className="block text-xs text-muted-foreground">
                    {action.description}
                  </span>
                </span>
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
