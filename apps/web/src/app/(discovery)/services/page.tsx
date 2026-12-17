import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { DirectoryList } from "@/features/public-directory"

export const metadata: Metadata = { title: "Healthcare services" }

export default async function Page({ searchParams }: {
  readonly searchParams: Promise<{ page?: string | string[]; q?: string | string[] }>
  
}) {
  
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageHeader title="Healthcare services" />
      <DirectoryList category="services" query={await searchParams} href={routes.discovery.services} />
    </Container>
  )
}
