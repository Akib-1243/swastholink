import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { SupportTicketDetail } from "@/features/support"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Support request" }

interface Props {
  readonly params: Promise<{ requestId: string }>
}

export default async function SupportDetailPage({ params }: Props) {
  await requireAuth(routes.support.index)
  const { requestId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Support request"
        description="Your request and the messages on it."
      />
      <Suspense
        key={requestId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <SupportTicketDetail id={requestId} />
      </Suspense>
    </Container>
  )
}
