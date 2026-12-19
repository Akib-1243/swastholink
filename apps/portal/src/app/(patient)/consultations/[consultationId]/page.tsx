import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { ConsultationDetails } from "@/features/consultations"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Consultation details" }

export default async function ConsultationDetailsPage({
  params,
}: {
  readonly params: Promise<{ consultationId: string }>
}) {
  const { consultationId } = await params
  await requireAuth(routes.consultations.detail(consultationId))

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Consultation details" />
      <Link
        className={`${buttonVariants({ variant: "outline", size: "sm" })} min-h-11 sm:min-h-8`}
        href={routes.consultations.index}
      >
        All consultations
      </Link>
      <ConsultationDetails id={consultationId} />
    </Container>
  )
}
