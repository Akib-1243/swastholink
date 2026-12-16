import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export const metadata: Metadata = { title: "Clinical" }

export default async function ClinicalPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <>
      <PageHeader
        title="Clinical"
        description="Navigate clinical resources in this workspace."
      />
      <SectionLinks
        label="Clinical"
        links={[
          {
            label: "Encounters",
            href: routes.workspaceScoped.clinical.encounters(workspaceId),
          },
          {
            label: "Notes",
            href: routes.workspaceScoped.clinical.notes(workspaceId),
          },
          {
            label: "Observations",
            href: routes.workspaceScoped.clinical.observations(workspaceId),
          },
          {
            label: "Diagnoses",
            href: routes.workspaceScoped.clinical.diagnoses(workspaceId),
          },
          {
            label: "Allergies",
            href: routes.workspaceScoped.clinical.allergies(workspaceId),
          },
        ]}
      />
    </>
  )
}
