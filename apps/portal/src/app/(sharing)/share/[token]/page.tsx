import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { SharedRecordView } from "@/features/sharing"

export const metadata: Metadata = { title: "Shared health record" }

interface Props {
  readonly params: Promise<{ token: string }>
}

export default async function SharedRecordPage({ params }: Props) {
  const { token } = await params

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Shared health record"
        description="The records a patient chose to share with you."
      />
      <Suspense
        key={token}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-28 w-full rounded-xl" />
          </div>
        }
      >
        <SharedRecordView token={token} />
      </Suspense>
    </Container>
  )
}
