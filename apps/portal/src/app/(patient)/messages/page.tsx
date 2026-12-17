import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { MessageThreadList } from "@/features/messaging"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Messages" }

interface Props {
  readonly searchParams: Promise<{ page?: string | string[] }>
}

function parsePage(raw: string | string[] | undefined): number {
  const value = Array.isArray(raw) ? raw[0] : raw
  if (!value || !/^[1-9]\d*$/.test(value)) {
    return 1
  }
  const parsed = Number.parseInt(value, 10)
  return Number.isSafeInteger(parsed) && parsed >= 1 ? parsed : 1
}

export default async function MessagesPage({ searchParams }: Props) {
  await requireAuth(routes.messages.index)
  const resolved = await searchParams
  const page = parsePage(resolved.page)

  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Messages"
        description="Conversations you have with your care team."
      />
      <Suspense
        key={page}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <MessageThreadList page={page} />
      </Suspense>
    </Container>
  )
}
