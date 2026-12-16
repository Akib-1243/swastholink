import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { ConnectionDetails } from "@/features/interoperability"

export const metadata: Metadata = { title: "Connection details" }

export default async function ConnectionPage({
  params,
}: {
  readonly params: Promise<{ connectionId: string }>
}) {
  const { connectionId } = await params

  return (
    <>
      <PageHeader
        title="Connection details"
        description="Configuration, permissions and activity."
      />
      <ConnectionDetails connectionId={connectionId} />
    </>
  )
}
