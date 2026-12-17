import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent, CardHeader, CardTitle } from "@swastholink/ui/components/card"
import { cn } from "@swastholink/ui/lib/utils"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Privacy" }

export default function SettingsPrivacyPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Privacy"
        description="Who can see your health records, and what you can change at any time."
      />
      <Card>
        <CardHeader>
          <CardTitle>
            <h2 className="break-words">Consent</h2>
          </CardTitle>
        </CardHeader>
        <CardContent className="space-y-3">
          <p className="text-sm text-muted-foreground">
            See every clinician who has permission to read or change your
            records, and withdraw that permission whenever you want.
          </p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.settings.consent}
          >
            Manage consent
          </Link>
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>
            <h2 className="break-words">Shared links</h2>
          </CardTitle>
        </CardHeader>
        <CardContent className="space-y-3">
          <p className="text-sm text-muted-foreground">
            Links that give a named clinician access to specific records. Each
            one can be withdrawn on its own.
          </p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.share.index}
          >
            Manage shared links
          </Link>
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>
            <h2 className="break-words">Private documents</h2>
          </CardTitle>
        </CardHeader>
        <CardContent className="space-y-3">
          <p className="text-sm text-muted-foreground">
            Documents you upload stay private unless you choose to share them.
          </p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.documents.index}
          >
            Manage documents
          </Link>
        </CardContent>
      </Card>
    </Container>
  )
}
