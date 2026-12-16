import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { MembershipList } from "@/features/memberships"

export const metadata: Metadata = { title: "Memberships" }

export default function MembershipsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Memberships"
        description="Your workspace memberships and server-assigned roles."
      />
      <MembershipList />
    </Container>
  )
}
