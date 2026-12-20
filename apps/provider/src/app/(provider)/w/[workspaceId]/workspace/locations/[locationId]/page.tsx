import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceLocationDetailView } from "@/features/workspace"

export const metadata: Metadata = { title: "Locations detail" }

export default function WorkspaceLocationsDetailPage() {
  return (
    <>
      <PageHeader
        title={"Locations detail"}
        description={"One location with its facts."}
      />
      <WorkspaceLocationDetailView />
    </>
  )
}
