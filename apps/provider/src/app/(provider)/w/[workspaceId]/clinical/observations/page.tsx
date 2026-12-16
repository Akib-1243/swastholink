import { Button } from "@swastholink/ui/components/button"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import {
  ObservationList,
  ObservationSummary,
} from "@/features/clinical-records"

export const metadata: Metadata = { title: "Observations" }

export default function ObservationsPage() {
  return (
    <>
      <PageHeader
        title="Observations"
        description="Vital signs and other measurements."
        actions={<Button disabled>Record observation</Button>}
      />
      <ObservationSummary />
      <ObservationList />
    </>
  )
}
