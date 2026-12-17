import { Container } from "@swastholink/ui/components/container"
import { slugRoute } from "@/config/routes"
import { DirectoryDetails } from "@/features/public-directory"

export default async function Page({ params }: {
  readonly params: Promise<{ slug: string; profession: string }>
}) {
  const { slug, profession } = await params
  return (
    <Container size="lg" className="space-y-6 py-8">
      <DirectoryDetails category="professionals" slug={slug} href={slugRoute.professionDirectory(profession)} filter={profession} />
    </Container>
  )
}
