import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { QueuesView } from "@/features/facility-operations"

export const metadata: Metadata = { title: "Queues" }

export default function QueuesPage() {
  return (
    <>
      <PageHeader
        title={"Queues"}
        description={"Queue tickets and their call order."}
      />
      <QueuesView />
    </>
  )
}
