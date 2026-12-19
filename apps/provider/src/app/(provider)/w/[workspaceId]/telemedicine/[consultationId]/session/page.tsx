import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { TelemedicineDetailView } from "@/features/telemedicine"

export const metadata: Metadata = { title: "Session" }

export default function TelemedicineSessionPage() {
  return (
    <>
      <PageHeader
        title="Session"
        description="The live telehealth session for this consultation."
      />
      <TelemedicineDetailView />
    </>
  )
}
