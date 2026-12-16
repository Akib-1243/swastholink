import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { MemberList } from "@/features/workspace"

export const metadata: Metadata = { title: "Members" }

export default function MembersPage() {
  return (
    <>
      <PageHeader
        title="Members"
        description="Staff, their roles and their access."
        actions={<Button disabled>Invite member</Button>}
      />
      <MemberList />
    </>
  )
}
