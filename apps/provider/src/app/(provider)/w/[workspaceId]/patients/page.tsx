import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export default async function PatientsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-8">
      <PageHeader
        title="Patients"
        description="Navigate patient management in this workspace."
      />
      <SectionLinks
        label="Patients"
        links={[
          {
            label: "Patient directory",
            href: routes.workspaceScoped.patients.directory(workspaceId),
          },
          {
            label: "Search patients",
            href: routes.workspaceScoped.patients.search(workspaceId),
          },
          {
            label: "Registration",
            href: routes.workspaceScoped.patients.registration(workspaceId),
          },
          {
            label: "Connect patients",
            href: routes.workspaceScoped.patients.connect(workspaceId),
          },
          {
            label: "Requests",
            href: routes.workspaceScoped.patients.requests(workspaceId),
          },
        ]}
      />
    </Container>
  )
}
