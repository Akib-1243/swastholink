import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { AddFamilyMemberForm } from "@/features/family"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Add family member" }

export default async function FamilyAddPage() {
  await requireAuth(routes.family.add)

  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Add a family member"
        description="Give the name and contact details of someone we may reach in an emergency."
      />
      <AddFamilyMemberForm />
    </Container>
  )
}
