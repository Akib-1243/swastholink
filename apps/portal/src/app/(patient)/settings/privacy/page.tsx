import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import { cn } from "@swastholink/ui/lib/utils"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Privacy" }

const FileTextIcon = icons["file-text"]

export default function SettingsPrivacyPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Privacy"
        description="Who can see your health records, and what you can change at any time."
      />
      <div className="grid gap-4 sm:grid-cols-2">
        <Card className="border-border/70 bg-card/90 shadow-sm">
          <CardHeader className="flex-row items-start gap-4">
            <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
              <icons.shield className="size-5" aria-hidden="true" />
            </span>
            <CardTitle>
              <h2 className="break-words text-lg font-semibold">Consent</h2>
            </CardTitle>
          </CardHeader>
          <CardContent className="space-y-4">
            <p className="text-sm text-muted-foreground">
              See every clinician who has permission to read or change your
              records, and withdraw that permission whenever you want.
            </p>
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 w-full sm:min-h-8 sm:w-auto"
              )}
              href={routes.settings.consent}
            >
              Manage consent
            </Link>
          </CardContent>
        </Card>

        <Card className="border-border/70 bg-card/90 shadow-sm">
          <CardHeader className="flex-row items-start gap-4">
            <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
              <icons.key className="size-5" aria-hidden="true" />
            </span>
            <CardTitle>
              <h2 className="break-words text-lg font-semibold">
                Shared links
              </h2>
            </CardTitle>
          </CardHeader>
          <CardContent className="space-y-4">
            <p className="text-sm text-muted-foreground">
              Links that give a named clinician access to specific records.
              Each one can be withdrawn on its own.
            </p>
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 w-full sm:min-h-8 sm:w-auto"
              )}
              href={routes.share.index}
            >
              Manage shared links
            </Link>
          </CardContent>
        </Card>

        <Card className="border-border/70 bg-card/90 shadow-sm">
          <CardHeader className="flex-row items-start gap-4">
            <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
              <FileTextIcon className="size-5" aria-hidden="true" />
            </span>
            <CardTitle>
              <h2 className="break-words text-lg font-semibold">
                Private documents
              </h2>
            </CardTitle>
          </CardHeader>
          <CardContent className="space-y-4">
            <p className="text-sm text-muted-foreground">
              Documents you upload stay private unless you choose to share
              them.
            </p>
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 w-full sm:min-h-8 sm:w-auto"
              )}
              href={routes.documents.index}
            >
              Manage documents
            </Link>
          </CardContent>
        </Card>
      </div>
    </Container>
  )
}
