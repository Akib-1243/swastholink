import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { MessagesView } from "@/features/messaging"

export const metadata: Metadata = { title: "Messages" }

export default function MessagesPage() {
  return (
    <>
      <PageHeader
        title={"Messages"}
        description={"Conversations with patients and colleagues."}
      />
      <MessagesView />
    </>
  )
}
