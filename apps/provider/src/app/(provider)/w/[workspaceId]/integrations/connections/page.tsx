import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ConnectionList } from "@/features/interoperability"

export const metadata: Metadata = { title: "Connections" }

export default function ConnectionsPage() {
  return (
    <>
      <PageHeader
        title="Connections"
        description="Systems connected to this workspace."
      />
      <ConnectionList />
    </>
  )
}
