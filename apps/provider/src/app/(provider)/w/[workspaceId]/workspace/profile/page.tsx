import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { OrganizationProfileForm } from "@/features/workspace"

export const metadata: Metadata = { title: "Organization profile" }

export default async function OrganizationProfilePage({
  params,
}: {
  readonly params: Promise<{ workspaceId: string }>
}) {
  const { workspaceId } = await params

  return (
    <>
      <PageHeader
        title="Organization profile"
        description="Identity, contact details and address."
      />
      <OrganizationProfileForm workspaceId={workspaceId} />
    </>
  )
}
