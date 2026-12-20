import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ResponsePrehospitalView } from "@/features/response"

export const metadata: Metadata = { title: "Prehospital" }

export default function ResponsePrehospitalPage() {
  return (
    <>
      <PageHeader
        title={"Prehospital"}
        description={"Care given before arrival."}
      />
      <ResponsePrehospitalView />
    </>
  )
}
