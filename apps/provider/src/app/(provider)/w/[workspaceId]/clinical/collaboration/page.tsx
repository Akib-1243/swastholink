import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ClinicalCollaborationView } from "@/features/clinical-records"

export const metadata: Metadata = { title: "Collaboration" }

export default function ClinicalCollaborationPage() {
  return (
    <>
      <PageHeader
        title={"Collaboration"}
        description={"Coordination between the clinicians on a case."}
      />
      <ClinicalCollaborationView />
    </>
  )
}
