import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { HelpArticle, helpArticleTitle, helpTopics } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

type Params = Promise<{ slug: string }>

/** Built-in topics are prebuilt; published help pages render on request. */
export const dynamicParams = true

export function generateStaticParams() {
  return helpTopics.map((topic) => ({ slug: topic.slug }))
}

export async function generateMetadata({ params }: { readonly params: Params }): Promise<Metadata> {
  const { slug } = await params
  const title = await helpArticleTitle(slug)
  return title ? pageMetadata({ title, path: `/help/${slug}` }) : { title: "Not found" }
}

export default async function HelpTopicPage({ params }: { readonly params: Params }) {
  const { slug } = await params
  return (
    <Container size="xl" className="py-8">
      <HelpArticle slug={slug} />
    </Container>
  )
}
