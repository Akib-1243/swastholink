import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default async function PatientsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <SectionEntry
      title="Patients"
      description="Navigate patient management in this workspace."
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
  )
}
