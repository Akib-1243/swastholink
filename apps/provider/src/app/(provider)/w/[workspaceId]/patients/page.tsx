import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Patients" }

export default async function PatientsPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <>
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
    </>
  )
}
