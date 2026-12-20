import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import {
  OrganizationDetails,
  organizationMetadata,
} from "@/features/organizations"

export async function generateMetadata({
  params,
}: {
  readonly params: Promise<{ organizationType: string; slug: string }>
}): Promise<Metadata> {
  const { organizationType, slug } = await params
  return organizationMetadata(organizationType, slug)
}

export default async function Page({
  params,
}: {
  readonly params: Promise<{ organizationType: string; slug: string }>
}) {
  const { organizationType, slug } = await params
  return (
    <Container size="xl" className="py-8">
      <OrganizationDetails organizationType={organizationType} slug={slug} />
    </Container>
  )
}
