import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplyRecallsView } from "@/features/supply"

export const metadata: Metadata = { title: "Recalls" }

export default function SupplyRecallsPage() {
  return (
    <>
      <PageHeader
        title={"Recalls"}
        description={"Product recalls and their progress."}
      />
      <SupplyRecallsView />
    </>
  )
}
