import { SectionEntry } from "@/components/layout/section-entry"
import { routes } from "@/config/routes"

export default async function ClinicalPage({
  params,
}: {
  params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params
  return (
    <SectionEntry
      title="Clinical"
      description="Navigate clinical resources in this workspace."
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
  )
}
