import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { GovernancePoliciesView } from "@/features/governance"

export const metadata: Metadata = { title: "Governance" }

export default function GovernancePage() {
  return (
    <>
      <PageHeader
        title={"Governance"}
        description={"Policies in force and their approval."}
      />
      <GovernancePoliciesView />
    </>
  )
}
