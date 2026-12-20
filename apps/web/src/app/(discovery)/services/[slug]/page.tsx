import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { ServiceDetails, serviceMetadata } from "@/features/services"

export async function generateMetadata({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}): Promise<Metadata> {
  const { slug } = await params
  return serviceMetadata(slug)
}

export default async function Page({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}) {
  const { slug } = await params
  return (
    <Container size="xl" className="py-8">
      <ServiceDetails slug={slug} />
    </Container>
  )
}
