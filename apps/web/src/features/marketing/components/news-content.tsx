import type { PublicArticleCategory } from "@swastholink/contracts"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { routes } from "@/config/routes"
import {
  DirectoryPagination,
  DirectoryTypeFilters,
  directoryHref,
} from "@/features/public-directory"
import { getArticles } from "../api/get-published-content"
import { ArticleCard } from "./article-card"

/** Published news and health articles, newest first, as cards with pages. */
export async function NewsContent({
  page = 1,
  category,
}: {
  readonly page?: number
  readonly category?: PublicArticleCategory
}) {
  const result = await getArticles({ page, category }).catch(() => null)
  const pages = result
    ? Math.max(
        1,
        Math.ceil(result.meta.total / Math.max(1, result.meta.perPage))
      )
    : 1

  return (
    <div className="space-y-6">
      <DirectoryTypeFilters
        label="Article type"
        active={category}
        items={[
          { value: "", label: "All", href: routes.public.news },
          {
            value: "news",
            label: "News",
            href: directoryHref(routes.public.news, { category: "news" }),
          },
          {
            value: "health",
            label: "Health guides",
            href: directoryHref(routes.public.news, { category: "health" }),
          },
        ]}
      />
      {result === null ? (
        <ErrorState
          title="Articles could not be loaded"
          description="Try again in a moment."
        />
      ) : result.data.length === 0 ? (
        <EmptyState
          icon="file-text"
          title="No articles yet"
          description="Announcements and health guides will appear here once they are published."
        />
      ) : (
        <>
          <MotionList
            as="ul"
            className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
          >
            {result.data.map((article) => (
              <MotionItem key={article.slug} as="li" className="h-full">
                <ArticleCard article={article} />
              </MotionItem>
            ))}
          </MotionList>
          <DirectoryPagination
            page={page}
            pages={pages}
            pageHref={(next) =>
              directoryHref(routes.public.news, { category, page: next })
            }
            label="Article pages"
          />
        </>
      )}
    </div>
  )
}
