import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default async function DiagnosticsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-8">
      <PageHeader
        title="Diagnostics"
        description="Navigate diagnostic operations in this workspace."
      />
      <SectionLinks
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
    </Container>
  )
}
