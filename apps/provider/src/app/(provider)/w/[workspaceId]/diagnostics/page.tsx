import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default async function DiagnosticsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <SectionEntry
      title="Diagnostics"
      description="Navigate diagnostic operations in this workspace."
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
  )
}
