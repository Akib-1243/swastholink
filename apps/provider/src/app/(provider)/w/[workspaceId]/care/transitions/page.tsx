import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareTransitionsView } from "@/features/care"

export const metadata: Metadata = { title: "Transitions" }

export default function CareTransitionsPage() {
  return (
    <>
      <PageHeader
        title={"Transitions"}
        description={"Hand-offs between care settings."}
      />
      <CareTransitionsView />
    </>
  )
}
