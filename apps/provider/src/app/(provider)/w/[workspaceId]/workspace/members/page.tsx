import { OrganizationPage } from "@/features/workspace/organization"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Members" }

export default function MembersPage() {
  return (
    <>
      <PageHeader
        title="Members"
        description="Staff, their roles and their access."
      />
      <OrganizationPage view="members" />
    </>
  )
}
