import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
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

/** Shortcuts to the things patients do most, as one panel of tiles. */
export function QuickActions() {
  return (
    <Card>
      <CardHeader>
        <CardTitle>Quick actions</CardTitle>
        <CardDescription>
          The things you do most, one tap away.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <nav aria-label="Quick actions">
          <ul className="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
            {actions.map((action) => {
              const Icon = icons[action.icon]
              const urgent = action.icon === "emergency"
              return (
                <li key={action.href} className="h-full">
                  <Link
                    href={action.href}
                    className="group ui-feedback flex h-full flex-col gap-3 rounded-xl border border-border bg-background p-4 outline-none hover:border-primary/40 hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-ring"
                  >
                    <span
                      className={cn(
                        "flex size-10 items-center justify-center rounded-full",
                        urgent
                          ? "bg-destructive/10 text-destructive"
                          : "bg-primary/10 text-primary"
                      )}
                    >
                      <Icon className="size-5" aria-hidden="true" />
                    </span>
                    <span className="min-w-0">
                      <span className="block text-sm font-medium">
                        {action.label}
                      </span>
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
      </CardContent>
    </Card>
  )
}
