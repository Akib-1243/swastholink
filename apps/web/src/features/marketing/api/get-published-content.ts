import "server-only"
import { ApiError } from "@swastholink/api-client"
import type {
  PublicArticleCategory,
  PublicContentPageType,
} from "@swastholink/contracts"
import { createDiscoveryClient } from "@/lib/api/server"

/** Null for a slug that is not published, so the page can show "not found". */
async function orNull<T>(read: Promise<T>): Promise<T | null> {
  try {
    return await read
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) return null
    throw error
  }
}

export async function getArticles(
  query: {
    page?: number
    perPage?: number
    category?: PublicArticleCategory
    q?: string
  } = {}
) {
  return (await createDiscoveryClient()).articles({ perPage: 12, ...query })
}

export async function getArticle(slug: string) {
  return orNull((await createDiscoveryClient()).article(slug))
}

/** Published pages of one type; an empty list when the API cannot be reached. */
export async function getContentPages(pageType: PublicContentPageType) {
  return (await createDiscoveryClient())
    .pages({ pageType, perPage: 50 })
    .then((page) => page.data)
    .catch(() => [])
}

export async function getContentPage(slug: string) {
  return orNull((await createDiscoveryClient()).page(slug))
}

export async function getJobOpenings() {
  return (await createDiscoveryClient()).jobOpenings({ perPage: 50 })
}

export async function getJobOpening(slug: string) {
  return orNull((await createDiscoveryClient()).jobOpening(slug))
}
