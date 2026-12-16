import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PracticeScheduleForm } from "@/features/practice"

export const metadata: Metadata = { title: "Practice schedule" }

export default function PracticeSchedulePage() {
  return (
    <>
      <PageHeader
        title="Practice schedule"
        description="The regular opening hours of your practice."
      />
      <PracticeScheduleForm />
    </>
  )
}
