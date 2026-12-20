import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { routes } from "@/config/routes"
import { ConsultationSession } from "@/features/consultations"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Session" }

interface Props {
  readonly params: Promise<{ consultationId: string }>
}

export default async function ConsultationsDetailSessionPage({
  params,
}: Props) {
  const { consultationId } = await params
  await requireAuth(routes.consultations.session(consultationId))
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Video visit"
        description="Join when your clinician is ready."
        actions={
          <Link
            href={routes.consultations.detail(consultationId)}
            className={buttonVariants({ variant: "outline" })}
          >
            <icons.arrow aria-hidden="true" className="rotate-180" />
            Consultation
          </Link>
        }
      />
      <ConsultationSession consultationId={consultationId} />
    </Container>
  )
}
