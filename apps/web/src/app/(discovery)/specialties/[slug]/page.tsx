import { Container } from "@swastholink/ui/components/container"
import { routes } from "@/config/routes"
import { DirectoryDetails } from "@/features/public-directory"

export default async function Page({ params }: {
  readonly params: Promise<{ slug: string }>
}) {
  const { slug } = await params
  return (
    <Container size="lg" className="space-y-6 py-8">
      <DirectoryDetails category="specialties" slug={slug} href={routes.discovery.specialties} />
    </Container>
  )
}
