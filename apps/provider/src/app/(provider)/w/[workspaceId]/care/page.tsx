import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CareHubView } from "@/features/care"

export const metadata: Metadata = { title: "Care" }

export default function CarePage() {
  return (
    <>
      <PageHeader
        title={"Care"}
        description={"Programs, plans, visits and the team delivering them."}
      />
      <CareHubView />
    </>
  )
}
