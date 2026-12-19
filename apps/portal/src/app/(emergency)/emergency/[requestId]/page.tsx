import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { ResponseRequestDetail } from "@/features/emergency"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Emergency request" }

interface Props {
  readonly params: Promise<{ requestId: string }>
}

export default async function EmergencyDetailPage({ params }: Props) {
  const { requestId } = await params
  await requireAuth(routes.emergency.detail(requestId))
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Emergency request"
        description="Where your request for help stands."
      />
      <ResponseRequestDetail id={requestId} />
    </Container>
  )
}
