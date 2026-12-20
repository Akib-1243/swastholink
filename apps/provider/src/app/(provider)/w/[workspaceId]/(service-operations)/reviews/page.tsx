import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ReviewsView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Reviews" }

export default function ReviewsPage() {
  return (
    <>
      <PageHeader
        title={"Reviews"}
        description={"Patient reviews and their publication."}
      />
      <ReviewsView />
    </>
  )
}
