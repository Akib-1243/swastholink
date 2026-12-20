import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { SpecialtyDetails, specialtyMetadata } from "@/features/specialties"

export async function generateMetadata({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}): Promise<Metadata> {
  const { slug } = await params
  return specialtyMetadata(slug)
}

export default async function Page({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}) {
  const { slug } = await params
  return (
    <Container size="xl" className="py-8">
      <SpecialtyDetails slug={slug} />
    </Container>
  )
}
