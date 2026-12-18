import { Container } from "@swastholink/ui/components/container"
import { OrganizationDetails } from "@/features/organizations"

export default async function Page({
  params,
}: {
  readonly params: Promise<{ organizationType: string; slug: string }>
}) {
  const { organizationType, slug } = await params
  return (
    <Container size="lg" className="py-8">
      <OrganizationDetails organizationType={organizationType} slug={slug} />
    </Container>
  )
}
