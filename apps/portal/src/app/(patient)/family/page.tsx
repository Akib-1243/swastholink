import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Family" }

const sections = [
  {
    title: "Family members",
    description:
      "The people a clinician may contact for you, and how to reach them.",
    href: routes.family.members,
    icon: "users" as const,
  },
  {
    title: "Family access",
    description: "Who may manage your health information on your behalf.",
    href: routes.family.access,
    icon: "key" as const,
  },
]

export default async function FamilyPage() {
  await requireAuth(routes.family.index)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Family"
        description="Keep the people we may contact, and the people who may act for you, up to date."
      />
      <ul className="grid gap-4 sm:grid-cols-2">
        {sections.map((section) => {
          const Icon = icons[section.icon]
          return (
            <li key={section.href}>
              <Card className="h-full border-border/70 bg-card/90 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-md motion-reduce:transform-none motion-reduce:transition-none">
                <CardHeader className="flex-row items-start gap-4">
                  <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 space-y-2">
                    <CardTitle>
                      <Link
                        className={cn(
                          "min-h-11 justify-start px-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2",
                          buttonVariants({ variant: "link", size: "sm" })
                        )}
                        href={section.href}
                      >
                        {section.title}
                      </Link>
                    </CardTitle>
                    <CardDescription>{section.description}</CardDescription>
                  </div>
                </CardHeader>
              </Card>
            </li>
          )
        })}
      </ul>
    </Container>
  )
}
