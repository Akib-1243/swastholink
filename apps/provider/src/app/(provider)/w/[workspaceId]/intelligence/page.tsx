import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"
import { ClinicalInsights } from "@/features/intelligence"

export const metadata: Metadata = { title: "Intelligence" }

export default async function IntelligencePage({
  params,
}: {
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Intelligence"
        description="Clinical summaries, trends and care insights."
      />
      <SectionLinks
        label="Intelligence"
        links={[
          {
            label: "Clinical summary",
            description:
              "Conditions, medications, allergies, observations and encounters",
            icon: "file-text",
            href: routes.workspaceScoped.intelligence.clinicalSummary(
              workspaceId
            ),
          },
        ]}
      />
      <ClinicalInsights />
    </>
  )
}
