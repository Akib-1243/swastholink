import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import {
  ProfessionalDetails,
  professionalMetadata,
} from "@/features/professionals"

export async function generateMetadata({
  params,
}: {
  readonly params: Promise<{ profession: string; slug: string }>
}): Promise<Metadata> {
  const { profession, slug } = await params
  return professionalMetadata(profession, slug)
}

export default async function Page({
  params,
}: {
  readonly params: Promise<{ profession: string; slug: string }>
}) {
  const { profession, slug } = await params
  return (
    <Container size="xl" className="py-8">
      <ProfessionalDetails profession={profession} slug={slug} />
    </Container>
  )
}
