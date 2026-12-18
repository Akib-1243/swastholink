import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import type { Metadata } from "next"
import { Suspense } from "react"
import { routes } from "@/config/routes"
import { FamilyMemberDetail } from "@/features/family"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Family member" }

interface Props {
  readonly params: Promise<{ memberId: string }>
}

export default async function FamilyMemberDetailPage({ params }: Props) {
  const { memberId } = await params
  await requireAuth(routes.family.member(memberId))

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Family member"
        description="The contact details saved for someone in your family list."
      />
      <Suspense
        key={memberId}
        fallback={
          <div role="status" aria-label="Loading" className="space-y-3">
            <Skeleton aria-hidden="true" className="h-32 w-full rounded-xl" />
            <Skeleton aria-hidden="true" className="h-40 w-full rounded-xl" />
          </div>
        }
      >
        <FamilyMemberDetail memberId={memberId} />
      </Suspense>
    </Container>
  )
}
