import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseCoverageView } from "@/features/response"

export const metadata: Metadata = { title: "Coverage" }

export default function ResponseCoveragePage() {
  return (
    <>
      <PageHeader title={"Coverage"} description={"Areas covered by response teams."} />
      <ResponseCoverageView />
    </>
  )
}
