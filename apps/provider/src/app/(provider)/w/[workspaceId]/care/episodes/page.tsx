import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareEpisodesView } from "@/features/care"

export const metadata: Metadata = { title: "Episodes" }

export default function CareEpisodesPage() {
  return (
    <>
      <PageHeader
        title={"Episodes"}
        description={"Care episodes and their lifecycle."}
      />
      <CareEpisodesView />
    </>
  )
}
