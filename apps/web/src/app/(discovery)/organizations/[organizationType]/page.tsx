import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { routes } from "@/config/routes"
import { OrganizationList } from "@/features/organizations"
import {
  isOrganizationType,
  organizationTypeHeading,
} from "@/features/public-directory"
import { pageMetadata } from "@/lib/seo/metadata"

type Params = Promise<{ organizationType: string }>

export async function generateMetadata({
  params,
}: {
  readonly params: Params
}): Promise<Metadata> {
  const { organizationType } = await params
  if (!isOrganizationType(organizationType)) return { title: "Not found" }
  return pageMetadata({
    title: organizationTypeHeading(organizationType),
    path: `/organizations/${organizationType}`,
  })
}

export default async function Page({
  params,
  searchParams,
}: {
  readonly params: Params
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  const { organizationType } = await params
  const title = isOrganizationType(organizationType)
    ? organizationTypeHeading(organizationType)
    : "Organizations"
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageIntro
        title={title}
        description="Approved organizations of this type. Filter by district."
        breadcrumb={[
          { label: "Organizations", href: routes.discovery.organizations },
          { label: title },
        ]}
      />
      <OrganizationList
        searchParams={await searchParams}
        organizationType={organizationType}
      />
    </Container>
  )
}
