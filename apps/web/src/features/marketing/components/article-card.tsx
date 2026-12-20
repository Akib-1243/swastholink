import type {
  PublicArticleCategory,
  PublicArticle,
} from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import Link from "next/link"
import { slugRoute } from "@/config/routes"
import { formatDate } from "../utils/text-blocks"

const categories: Record<PublicArticleCategory, string> = {
  news: "News",
  health: "Health guides",
}

/** One published article as a card: cover, type, review mark, date, title and summary. */
export function ArticleCard({ article }: { readonly article: PublicArticle }) {
  return (
    <article className="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-card shadow-sm shadow-foreground/5 transition focus-within:ring-3 focus-within:ring-ring/50 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-primary/10 motion-reduce:transition-none">
      {article.coverUrl ? (
        // eslint-disable-next-line @next/next/no-img-element -- published media served by Laravel with its own cache headers
        <img
          src={article.coverUrl}
          alt=""
          className="aspect-[16/9] w-full object-cover"
          loading="lazy"
        />
      ) : (
        <div
          className="aspect-[16/9] w-full bg-gradient-to-br from-primary/15 to-secondary/20"
          aria-hidden="true"
        />
      )}
      <div className="flex flex-1 flex-col gap-3 p-5">
        <div className="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
          <Badge variant="secondary">{categories[article.category]}</Badge>
          {article.medicallyReviewed ? (
            <Badge variant="outline">Medically reviewed</Badge>
          ) : null}
          {formatDate(article.publishedAt) ? (
            <time dateTime={article.publishedAt ?? undefined}>
              {formatDate(article.publishedAt)}
            </time>
          ) : null}
        </div>
        <h2 className="text-lg font-medium text-foreground">
          <Link
            href={slugRoute.news(article.slug)}
            className="outline-none after:absolute after:inset-0 hover:underline"
          >
            {article.title}
          </Link>
        </h2>
        {article.summary ? (
          <p className="line-clamp-3 text-sm text-muted-foreground">
            {article.summary}
          </p>
        ) : null}
      </div>
    </article>
  )
}
