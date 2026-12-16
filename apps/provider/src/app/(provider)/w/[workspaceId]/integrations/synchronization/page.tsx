import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SynchronizationList } from "@/features/interoperability"

export const metadata: Metadata = { title: "Synchronization" }

export default function SynchronizationPage() {
  return (
    <>
      <PageHeader
        title="Synchronization"
        description="The health and history of data synchronization."
      />
      <SynchronizationList />
    </>
  )
}
