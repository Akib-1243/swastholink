import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ConnectionRequestList } from "@/features/patient-connections"

export const metadata: Metadata = { title: "Patient requests" }

export default function PatientRequestsPage() {
  return (
    <>
      <PageHeader
        title="Patient requests"
        description="Requests from patients that need a review."
      />
      <ConnectionRequestList />
    </>
  )
}
