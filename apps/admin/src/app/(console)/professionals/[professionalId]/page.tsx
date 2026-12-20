import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { ProfessionalDetail } from "@/features/verification"
import { getProfessionalReview } from "@/lib/server/professional-review"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Professionals detail" }

export default async function ProfessionalDetailPage({
  params,
  searchParams,
}: {
  readonly params: Promise<{ professionalId: string }>
  readonly searchParams: Promise<{ verificationRequestId?: string }>
}) {
  const session = await requireAdminAccess(routes.professionals.index)
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  const [{ professionalId }, { verificationRequestId }] = await Promise.all([
    params,
    searchParams,
  ])
  const result = await getProfessionalReview(
    professionalId,
    verificationRequestId
  )

  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Professional detail"
        description="Profile and verification information visible to your account."
      />
      <ProfessionalDetail
        {...result}
        canReview={canPlatform(session, "verification.review")}
      />
    </Container>
  )
}
