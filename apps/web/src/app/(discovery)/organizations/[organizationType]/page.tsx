import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { slugRoute } from "@/config/routes"
import { DirectoryList } from "@/features/public-directory"

export const metadata: Metadata = { title: "Organizations" }

export default async function Page({ searchParams, params }: {
  readonly searchParams: Promise<{ page?: string | string[]; q?: string | string[] }>
  readonly params: Promise<{ organizationType: string }>
}) {
  const { organizationType } = await params
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Organizations" />
      <DirectoryList category="organizations" query={await searchParams} href={slugRoute.organizationCategory(organizationType)} filter={organizationType} />
    </Container>
  )
}
