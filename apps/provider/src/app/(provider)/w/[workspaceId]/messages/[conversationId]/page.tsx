import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { MessageDetailView } from "@/features/messaging"

export const metadata: Metadata = { title: "Messages detail" }

export default function MessagesDetailPage() {
  return (
    <>
      <PageHeader
        title={"Messages detail"}
        description={"One conversation with its facts."}
      />
      <MessageDetailView />
    </>
  )
}
