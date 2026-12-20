import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareEnrollmentView } from "@/features/care"

export const metadata: Metadata = { title: "Enrollment" }

export default function CareEnrollmentPage() {
  return (
    <>
      <PageHeader
        title={"Enrollment"}
        description={"Patients enrolled in care programs."}
      />
      <CareEnrollmentView />
    </>
  )
}
