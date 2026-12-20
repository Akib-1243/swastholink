import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { PageIntro } from "@/components/common/page-intro"
import { routes } from "@/config/routes"
import { ProfessionalList } from "@/features/professionals"
import { isProfession, professionHeading } from "@/features/public-directory"
import { pageMetadata } from "@/lib/seo/metadata"

type Params = Promise<{ profession: string }>

export async function generateMetadata({
  params,
}: {
  readonly params: Params
}): Promise<Metadata> {
  const { profession } = await params
  if (!isProfession(profession)) return { title: "Not found" }
  return pageMetadata({
    title: professionHeading(profession),
    path: `/professionals/${profession}`,
  })
}

export default async function Page({
  params,
  searchParams,
}: {
  readonly params: Params
  readonly searchParams: Promise<Record<string, string | string[] | undefined>>
}) {
  const { profession } = await params
  const title = isProfession(profession)
    ? professionHeading(profession)
    : "Professionals"
  return (
    <Container size="xl" className="space-y-6 py-8">
      <PageIntro
        title={title}
        description="Browse published professionals in this field and filter by specialty."
        breadcrumb={[
          { label: "Professionals", href: routes.discovery.professionals },
          { label: title },
        ]}
      />
      <ProfessionalList
        searchParams={await searchParams}
        profession={profession}
      />
    </Container>
  )
}
