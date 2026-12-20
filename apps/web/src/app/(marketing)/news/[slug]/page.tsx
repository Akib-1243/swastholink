import { Container } from "@swastholink/ui/components/container"
import type { Metadata } from "next"
import { NewsArticle, newsArticleTitle } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

type Params = Promise<{ slug: string }>

export async function generateMetadata({ params }: { readonly params: Params }): Promise<Metadata> {
  const { slug } = await params
  const found = await newsArticleTitle(slug)
  return found
    ? pageMetadata({ title: found.title, description: found.description ?? undefined, path: `/news/${slug}` })
    : { title: "Not found" }
}

export default async function NewsArticlePage({ params }: { readonly params: Params }) {
  const { slug } = await params
  return (
    <Container size="lg" className="py-8">
      <NewsArticle slug={slug} />
    </Container>
  )
}
