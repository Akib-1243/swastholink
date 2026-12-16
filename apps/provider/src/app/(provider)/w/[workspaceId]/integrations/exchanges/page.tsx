import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ExchangeList } from "@/features/interoperability"

export const metadata: Metadata = { title: "Data exchanges" }

export default function ExchangesPage() {
  return (
    <>
      <PageHeader
        title="Data exchanges"
        description="Data received from and sent to connected systems."
      />
      <ExchangeList />
    </>
  )
}
