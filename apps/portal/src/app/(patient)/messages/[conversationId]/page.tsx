import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { MessageThreadDetail } from "@/features/messaging"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Conversation" }

interface Props {
  readonly params: Promise<{ conversationId: string }>
}

export default async function MessagesDetailPage({ params }: Props) {
  await requireAuth(routes.messages.index)
  const { conversationId } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Conversation"
        description="The messages in this conversation."
      />
      <Suspense
        key={conversationId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-24 w-full rounded-xl" />
          </div>
        }
      >
        <MessageThreadDetail id={conversationId} />
      </Suspense>
    </Container>
  )
}
