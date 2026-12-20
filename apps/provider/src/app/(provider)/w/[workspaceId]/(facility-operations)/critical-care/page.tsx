import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CriticalCareView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Critical Care" }

export default function CriticalCarePage() {
  return (
    <>
      <PageHeader
        title={"Critical Care"}
        description={"Critical care stays and their acuity."}
      />
      <CriticalCareView />
    </>
  )
}
