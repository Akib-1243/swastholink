import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { TelemedicineView } from "@/features/telemedicine"

export const metadata: Metadata = { title: "Telemedicine" }

export default function TelemedicinePage() {
  return (
    <>
      <PageHeader
        title={"Telemedicine"}
        description={"Telehealth consultations in this workspace."}
      />
      <TelemedicineView />
    </>
  )
}
