import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AdmissionsView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Admissions" }

export default function AdmissionsPage() {
  return (
    <>
      <PageHeader title={"Admissions"} description={"Requests to admit a patient, and where each one stands."} />
      <AdmissionsView />
    </>
  )
}
