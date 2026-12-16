import { Records } from "@/features/workspace/records"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Observations" }

export default function ObservationsPage() {
  return (
    <>
      <PageHeader
        title="Observations"
        description="Vital signs and other measurements."
      />
      <Records kind="observations" />
    </>
  )
}
