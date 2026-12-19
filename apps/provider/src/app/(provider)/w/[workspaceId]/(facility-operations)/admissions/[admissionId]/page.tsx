import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AdmissionDetailView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Admissions detail" }

export default function AdmissionsDetailPage() {
  return (
    <>
      <PageHeader title={"Admissions detail"} description={"One admission with its facts and allowed actions."} />
      <AdmissionDetailView />
    </>
  )
}
