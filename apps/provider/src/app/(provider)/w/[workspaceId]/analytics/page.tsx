import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { WorkspaceSection } from "@/components/layout/workspace-section"
import {
  AnalyticsCharts,
  AnalyticsPeriodFilter,
  AnalyticsSummary,
} from "@/features/analytics"

export const metadata: Metadata = { title: "Analytics" }

export default function AnalyticsPage() {
  return (
    <WorkspaceSection label="Analytics">
      <PageHeader
        title="Analytics"
        description="Practice activity and patient trends."
        actions={<AnalyticsPeriodFilter />}
      />
      <AnalyticsSummary />
      <AnalyticsCharts />
    </WorkspaceSection>
  )
}
