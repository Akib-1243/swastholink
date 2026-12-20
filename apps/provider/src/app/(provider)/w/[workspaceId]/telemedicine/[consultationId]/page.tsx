import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { TelemedicineDetailView } from "@/features/telemedicine"

export const metadata: Metadata = { title: "Telemedicine detail" }

export default function TelemedicineDetailPage() {
  return (
    <>
      <PageHeader
        title={"Telemedicine detail"}
        description={"One telehealth consultation with its facts."}
      />
      <TelemedicineDetailView />
    </>
  )
}
