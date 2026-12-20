import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PracticeHubView } from "@/features/practice"

export const metadata: Metadata = { title: "Practice" }

export default function PracticePage() {
  return (
    <>
      <PageHeader
        title={"Practice"}
        description={"Profile, schedule, credentials and specialties."}
      />
      <PracticeHubView />
    </>
  )
}
