import { buttonVariants } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { icons } from "@swastholink/ui/icons"
import type { Metadata } from "next"
import Link from "next/link"
import { pageFrom } from "@/components/common/format"
import { routes } from "@/config/routes"
import { TelehealthSessions } from "@/features/healthcare"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Telemedicine" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

export default async function HealthcareTelemedicinePage({
  searchParams,
}: Props) {
  await requireAuth(routes.healthcare.telemedicine)
  const page = pageFrom((await searchParams).page)
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Telemedicine"
        description="See a doctor by video from home. Your past and upcoming sessions are below."
        actions={
          <Link href={routes.appointments.book} className={buttonVariants()}>
            <icons.video aria-hidden="true" />
            Book a video visit
          </Link>
        }
      />
      <TelehealthSessions page={page} />
    </Container>
  )
}
