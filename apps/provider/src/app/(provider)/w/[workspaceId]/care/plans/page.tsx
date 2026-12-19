import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { CarePlansView } from "@/features/care"

export const metadata: Metadata = { title: "Plans" }

export default function CarePlansPage() {
  return (
    <>
      <PageHeader title={"Plans"} description={"Personalised care plans."} />
      <CarePlansView />
    </>
  )
}
