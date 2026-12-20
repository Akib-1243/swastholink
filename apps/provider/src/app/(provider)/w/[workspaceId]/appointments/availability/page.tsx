import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { AvailabilityPlan } from "@/features/appointments"
import { Availability } from "@/features/workspace"

export const metadata: Metadata = { title: "Availability" }

export default async function AvailabilityPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Availability"
        description="Your weekly hours, the days off, and the bookable slots."
      />

      <AvailabilityPlan workspaceId={workspaceId} />

      <Availability />
    </>
  )
}
