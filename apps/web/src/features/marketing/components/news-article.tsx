import { Badge } from "@swastholink/ui/components/badge"
import { notFound } from "next/navigation"
import { PageIntro } from "@/components/common/page-intro"
import { routes, slugRoute } from "@/config/routes"
import { getArticle } from "../api/get-published-content"
import { formatDate, textToBlocks } from "../utils/text-blocks"
import { CtaBand } from "./cta-band"
import { RichText } from "./rich-text"

/** One published article. Drafts and archived articles are not found. */
export async function NewsArticle({ slug }: { readonly slug: string }) {
  const article = await getArticle(slug)
  if (!article) notFound()
  const published = formatDate(article.publishedAt)
  const reviewed = formatDate(article.reviewedOn)

  return (
    <article className="space-y-8">
      <PageIntro
        title={article.title}
        description={article.summary ?? undefined}
        breadcrumb={[
          { label: "News", href: routes.public.news },
          { label: article.title },
        ]}
      />
      <div className="flex flex-wrap items-center gap-2 text-sm text-muted-foreground">
        <Badge variant="secondary">
          {article.category === "health" ? "Health guide" : "News"}
        </Badge>
        {published ? (
          <time dateTime={article.publishedAt ?? undefined}>
            Published {published}
          </time>
        ) : null}
        {article.medicallyReviewed ? (
          <Badge variant="outline">
            Medically reviewed{reviewed ? ` on ${reviewed}` : ""}
          </Badge>
        ) : null}
        {article.specialty ? (
          <a
            className="text-primary underline-offset-4 hover:underline"
            href={slugRoute.specialty(article.specialty.slug)}
          >
            {article.specialty.name}
          </a>
        ) : null}
      </div>
      {article.coverUrl ? (
        // eslint-disable-next-line @next/next/no-img-element -- published media served by Laravel
        <img
          src={article.coverUrl}
          alt=""
          className="aspect-[21/9] w-full rounded-3xl object-cover"
        />
      ) : null}
      <div lang={article.language}>
        <RichText blocks={textToBlocks(article.body)} />
      </div>
      {article.category === "health" ? (
        <p className="max-w-prose rounded-2xl bg-muted/50 p-4 text-sm text-muted-foreground">
          This guide is general information, not medical advice. Talk to a
          professional about your own health. In an emergency call 999.
        </p>
      ) : null}
      <CtaBand
        title="Find care that fits"
        description="Compare verified doctors, labs and hospitals, then book in the patient portal."
        primary={{
          label: "Find a doctor",
          href: routes.discovery.professionals,
        }}
        secondary={{ label: "More articles", href: routes.public.news }}
      />
    </article>
  )
}

export async function newsArticleTitle(slug: string) {
  const article = await getArticle(slug).catch(() => null)
  return article ? { title: article.title, description: article.summary } : null
}
