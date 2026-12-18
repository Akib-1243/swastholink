import { Container } from "@swastholink/ui/components/container"
import { ProfessionalDetails } from "@/features/professionals"

export default async function Page({
  params,
}: {
  readonly params: Promise<{ profession: string; slug: string }>
}) {
  const { profession, slug } = await params
  return (
    <Container size="lg" className="py-8">
      <ProfessionalDetails profession={profession} slug={slug} />
    </Container>
  )
}
