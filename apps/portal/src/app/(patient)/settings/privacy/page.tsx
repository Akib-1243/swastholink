import type { Metadata } from "next"
import Link from "next/link"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Privacy" }

const topics: readonly {
  title: string
  text: string
  action: string
  href: string
  icon: IconName
}[] = [
  {
    title: "Consent",
    text: "See every clinician who has permission to read or change your records, and withdraw that permission whenever you want.",
    action: "Manage consent",
    href: routes.settings.consent,
    icon: "shield",
  },
  {
    title: "Shared links",
    text: "Links that give a named clinician access to specific records. Each one can be withdrawn on its own.",
    action: "Manage shared links",
    href: routes.share.index,
    icon: "key",
  },
  {
    title: "Private documents",
    text: "Documents you upload stay private unless you choose to share them.",
    action: "Manage documents",
    href: routes.documents.index,
    icon: "file-text",
  },
]

export default function SettingsPrivacyPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Privacy"
        description="Who can see your health records, and what you can change at any time."
      />
      <div className="grid gap-4 sm:grid-cols-2">
        {topics.map((topic) => {
          const Icon = icons[topic.icon]
          return (
            <Card key={topic.title}>
              <CardHeader className="flex-row items-start gap-4">
                <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                  <Icon className="size-5" aria-hidden="true" />
                </span>
                <div className="min-w-0 space-y-1">
                  <CardTitle>
                    <h2 className="text-lg leading-snug font-semibold break-words">
                      {topic.title}
                    </h2>
                  </CardTitle>
                  <CardDescription>{topic.text}</CardDescription>
                </div>
              </CardHeader>
              <CardContent className="mt-auto">
                <Link
                  href={topic.href}
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 w-full sm:min-h-8 sm:w-auto"
                  )}
                >
                  {topic.action}
                  <icons.arrow aria-hidden="true" />
                </Link>
              </CardContent>
            </Card>
          )
        })}
      </div>
    </Container>
  )
}
