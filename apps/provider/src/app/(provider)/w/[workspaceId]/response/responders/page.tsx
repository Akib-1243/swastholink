import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponseRespondersView } from "@/features/response"

export const metadata: Metadata = { title: "Responders" }

export default function ResponseRespondersPage() {
  return (
    <>
      <PageHeader
        title={"Responders"}
        description={"Responders and their availability."}
      />
      <ResponseRespondersView />
    </>
  )
}
