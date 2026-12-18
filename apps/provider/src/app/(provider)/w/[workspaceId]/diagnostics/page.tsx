import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Diagnostics" }

export default async function DiagnosticsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <>
      <PageHeader
        title="Diagnostics"
        description="Navigate diagnostic operations in this workspace."
      />
      <NavList
        label="Diagnostics"
        links={[
          {
            label: "Orders",
            href: routes.workspaceScoped.diagnostics.orders(workspaceId),
          },
          {
            label: "Results",
            href: routes.workspaceScoped.diagnostics.results(workspaceId),
          },
          {
            label: "Reports",
            href: routes.workspaceScoped.diagnostics.reports(workspaceId),
          },
        ]}
      />
    </>
  )
}
