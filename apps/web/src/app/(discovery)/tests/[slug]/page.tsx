import { Container } from "@swastholink/ui/components/container"
import { TestDetails } from "@/features/tests"

export default async function Page({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}) {
  const { slug } = await params
  return (
    <Container size="lg" className="py-8">
      <TestDetails slug={slug} />
    </Container>
  )
}
