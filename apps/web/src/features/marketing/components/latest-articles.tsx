import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { Section } from "@swastholink/ui/components/section"
import { routes } from "@/config/routes"
import { getArticles } from "../api/get-published-content"
import { ArticleCard } from "./article-card"

/** The three newest articles for the home page; hidden when none are published or on failure. */
export async function LatestArticles() {
  const articles =
    (await getArticles({ page: 1, perPage: 3 }).catch(() => null))?.data ?? []
  if (articles.length === 0) return null
  return (
    <Section spacing="md" aria-labelledby="home-news">
      <Container size="xl" className="space-y-6">
        <div className="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
          <div className="space-y-1">
            <h2
              id="home-news"
              className="text-2xl font-medium tracking-tight text-foreground"
            >
              News and health guides
            </h2>
            <p className="text-sm text-muted-foreground">
              Updates from SwasthoLink and medically reviewed advice.
            </p>
          </div>
          <ButtonLink
            variant="outline"
            className="rounded-full"
            href={routes.public.news}
          >
            All articles
          </ButtonLink>
        </div>
        <ul className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          {articles.map((article) => (
            <li key={article.slug} className="h-full">
              <ArticleCard article={article} />
            </li>
          ))}
        </ul>
      </Container>
    </Section>
  )
}
