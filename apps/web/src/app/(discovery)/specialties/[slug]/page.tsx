import { Container } from "@swastholink/ui/components/container"
import { SpecialtyDetails } from "@/features/specialties"

export default async function Page({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}) {
  const { slug } = await params
  return (
    <Container size="lg" className="py-8">
      <SpecialtyDetails slug={slug} />
    </Container>
  )
}
