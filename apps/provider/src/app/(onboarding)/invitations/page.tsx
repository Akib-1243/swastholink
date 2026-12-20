import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { InvitationsView } from "@/features/onboarding"

export const metadata: Metadata = { title: "Invitations" }

export default function InvitationsPage() {
  return (
    <>
      <PageHeader
        title={"Invitations"}
        description={"Workspace invitations sent to you, and their status."}
      />
      <InvitationsView />
    </>
  )
}
