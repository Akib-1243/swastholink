import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PharmacyDispensingView } from "@/features/pharmacy"

export const metadata: Metadata = { title: "Dispensing" }

export default function PharmacyDispensingPage() {
  return (
    <>
      <PageHeader
        title={"Dispensing"}
        description={"Dispense records for prescriptions."}
      />
      <PharmacyDispensingView />
    </>
  )
}
