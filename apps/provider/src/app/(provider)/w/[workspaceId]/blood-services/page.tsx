import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { BloodServicesView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Blood Services" }

export default function BloodServicesPage() {
  return (
    <>
      <PageHeader
        title={"Blood Services"}
        description={"Blood units, screening and issue."}
      />
      <BloodServicesView />
    </>
  )
}
