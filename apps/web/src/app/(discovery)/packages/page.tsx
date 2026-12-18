import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { PackageList } from "@/features/packages"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Packages",
  description: "Health packages that bundle services and tests at one price.",
  path: "/packages",
})

export default async function Page({
  searchParams,
}: {
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageIntro title={"Health packages"} description="Bundled checkups and tests from approved providers, with their prices." breadcrumb={[{ label: "Packages" }]} />
      <PackageList searchParams={await searchParams} />
    </Container>
  )
}
