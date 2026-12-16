import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ExchangeDetails } from "@/features/interoperability"

export const metadata: Metadata = { title: "Exchange details" }

export default async function ExchangePage({
  params,
}: {
  readonly params: Promise<{ exchangeId: string }>
}) {
  const { exchangeId } = await params

  return (
    <>
      <PageHeader
        title="Exchange details"
        description="Direction, payload and processing events."
      />
      <ExchangeDetails exchangeId={exchangeId} />
    </>
  )
}
