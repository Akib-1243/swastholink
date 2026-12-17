import { buttonVariants } from "@swastholink/ui/components/button"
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
      <ul className="space-y-3">
        {sections.map((section) => {
          const Icon = icons[section.icon]
          return (
            <li key={section.href}>
              <Link
                className={cn(
                  buttonVariants({ variant: "outline" }),
                  "min-h-11 w-full justify-start gap-3 sm:min-h-8"
                )}
                href={section.href}
              >
                <Icon aria-hidden="true" />
                <span className="flex flex-col items-start">
                  <span>{section.title}</span>
                  <span className="text-sm font-normal text-muted-foreground">
                    {section.description}
                  </span>
                </span>
              </Link>
            </li>
          )
        })}
      </ul>
    </Container>
  )
}
