import { Container } from "@swastholink/ui/components/container"
import { ServiceDetails } from "@/features/services"

export default async function Page({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}) {
  const { slug } = await params
  return (
    <Container size="lg" className="py-8">
      <ServiceDetails slug={slug} />
    </Container>
  )
}
