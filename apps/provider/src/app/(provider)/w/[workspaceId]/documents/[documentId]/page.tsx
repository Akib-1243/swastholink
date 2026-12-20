import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DocumentDetailView } from "@/features/documents"

export const metadata: Metadata = { title: "Documents detail" }

export default function DocumentsDetailPage() {
  return (
    <>
      <PageHeader
        title={"Documents detail"}
        description={"One document with its facts and allowed actions."}
      />
      <DocumentDetailView />
    </>
  )
}
