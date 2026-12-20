import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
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
  {
    label: "Book a visit",
    description: "Doctors and open times",
    href: routes.appointments.book,
    icon: "calendar",
  },
  {
    label: "Lab reports",
    description: "Results and values",
    href: routes.health.labReports,
    icon: "flask",
  },
  {
    label: "Prescriptions",
    description: "Your medicines",
    href: routes.health.prescriptions,
    icon: "pill",
  },
  {
    label: "Pay bills",
    description: "Invoices and receipts",
    href: routes.billing.index,
    icon: "wallet",
  },
  {
    label: "Documents",
    description: "Upload and share",
    href: routes.documents.index,
    icon: "file",
  },
  {
    label: "Emergency",
    description: "Get help fast",
    href: routes.emergency.index,
    icon: "emergency",
  },
]

/** Shortcuts to the things patients do most, as one panel of borderless tiles. */
export function QuickActions() {
  return (
    <Card className="rounded-3xl">
      <CardHeader>
        <CardTitle>Quick actions</CardTitle>
        <CardDescription>The things you do most, one tap away.</CardDescription>
      </CardHeader>
      <CardContent>
        <nav aria-label="Quick actions">
          <MotionList className="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
            {actions.map((action) => {
              const Icon = icons[action.icon]
              const urgent = action.icon === "emergency"
              return (
                <MotionItem key={action.href} className="h-full">
                  <Link
                    href={action.href}
                    className="group flex h-full flex-col gap-3 rounded-2xl bg-muted/50 p-4 transition ui-feedback duration-300 outline-none hover:-translate-y-0.5 hover:bg-primary/5 hover:shadow-lg hover:shadow-primary/10 focus-visible:outline-2 focus-visible:outline-ring motion-reduce:transition-none"
                  >
                    <span
                      className={cn(
                        "flex size-11 items-center justify-center rounded-2xl transition-transform group-hover:scale-105",
                        urgent
                          ? "bg-destructive/10 text-destructive"
                          : "bg-gradient-to-br from-primary/20 to-primary/5 text-primary"
                      )}
                    >
                      <Icon className="size-5" aria-hidden="true" />
                    </span>
                    <span className="min-w-0">
                      <span className="block text-sm font-semibold">
                        {action.label}
                      </span>
                      <span className="block text-xs text-muted-foreground">
                        {action.description}
                      </span>
                    </span>
                  </Link>
                </MotionItem>
              )
            })}
          </MotionList>
        </nav>
      </CardContent>
    </Card>
  )
}
