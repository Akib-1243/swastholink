import { Container } from "@swastholink/ui/components/container"
import { PackageDetails } from "@/features/packages"

export default async function Page({
  params,
}: {
  readonly params: Promise<{ slug: string }>
}) {
  const { slug } = await params
  return (
    <Container size="xl" className="py-8">
      <PackageDetails slug={slug} />
    </Container>
  )
}
