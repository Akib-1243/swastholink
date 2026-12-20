import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseDispatchView } from "@/features/response"

export const metadata: Metadata = { title: "Dispatch" }

export default function ResponseDispatchPage() {
  return (
    <>
      <PageHeader
        title={"Dispatch"}
        description={"Dispatch queue and outcomes."}
      />
      <ResponseDispatchView />
    </>
  )
}
