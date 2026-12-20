import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseHandoversView } from "@/features/response"

export const metadata: Metadata = { title: "Handovers" }

export default function ResponseHandoversPage() {
  return (
    <>
      <PageHeader
        title={"Handovers"}
        description={"Handovers to receiving facilities."}
      />
      <ResponseHandoversView />
    </>
  )
}
