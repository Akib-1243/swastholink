import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ProfileSettings } from "@/features/profile"

export const metadata: Metadata = { title: "Profile" }

export default function ProfilePage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Profile"
        description="Manage your display name and verified login address."
      />
      <ProfileSettings />
    </Container>
  )
}
