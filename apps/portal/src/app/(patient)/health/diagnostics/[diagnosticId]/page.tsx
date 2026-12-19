import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { CareRecordDetail } from "@/features/care-records"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Diagnostic test" }

interface Props {
  readonly params: Promise<{ diagnosticId: string }>
}

export default async function HealthDiagnosticDetailPage({ params }: Props) {
  const { diagnosticId } = await params
  await requireAuth(routes.health.diagnostic(diagnosticId))
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Diagnostic test"
        actions={
          <Link
            href={routes.health.diagnostics}
            className={buttonVariants({ variant: "outline" })}
          >
            <icons.arrow aria-hidden="true" className="rotate-180" />
            Back
          </Link>
        }
      />
      <CareRecordDetail kind="laboratory" id={diagnosticId} />
    </Container>
  )
}
