import { Container } from "@swastholink/ui/components/container"
import { slugRoute } from "@/config/routes"
import { DirectoryDetails } from "@/features/public-directory"

export default async function Page({ params }: {
  readonly params: Promise<{ slug: string; organizationType: string }>
}) {
  const { slug, organizationType } = await params
  return (
    <Container size="lg" className="space-y-6 py-8">
      <DirectoryDetails category="organizations" slug={slug} href={slugRoute.organizationCategory(organizationType)} filter={organizationType} />
    </Container>
  )
}
