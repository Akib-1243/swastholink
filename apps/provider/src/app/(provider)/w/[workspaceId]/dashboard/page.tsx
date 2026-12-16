import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import {
  DashboardSummary,
  QuickLinks,
  RecentActivity,
  TodayAppointments,
} from "@/features/dashboard"

export const metadata: Metadata = { title: "Dashboard" }

export default async function DashboardPage({
  params,
}: {
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <WorkspaceSection label="Dashboard">
      <PageHeader
        title="Dashboard"
        description="Patients, appointments and activity in this workspace."
      />
      <DashboardSummary />
      <div className="grid gap-6 lg:grid-cols-2">
        <TodayAppointments workspaceId={workspaceId} />
        <RecentActivity />
      </div>
      <QuickLinks workspaceId={workspaceId} />
    </WorkspaceSection>
  )
}
