import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareCaregiversView } from "@/features/care"

export const metadata: Metadata = { title: "Caregivers" }

export default function CareCaregiversPage() {
  return (
    <>
      <PageHeader
        title={"Caregivers"}
        description={"People caring for enrolled patients."}
      />
      <CareCaregiversView />
    </>
  )
}
