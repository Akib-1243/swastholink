import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareEpisodeDetailView } from "@/features/care"

export const metadata: Metadata = { title: "Episodes detail" }

export default function CareEpisodesDetailPage() {
  return (
    <>
      <PageHeader
        title={"Episodes detail"}
        description={"One care episode with its facts and allowed actions."}
      />
      <CareEpisodeDetailView />
    </>
  )
}
