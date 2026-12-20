import type { Metadata } from "next"
import { siteConfig } from "@/config/site"

/** Title, description, canonical address and Open Graph for one page. */
export function pageMetadata({
  title,
  description,
  path,
}: {
  readonly title: string
  readonly description?: string
  readonly path: string
}): Metadata {
  return {
    title,
    description,
    alternates: { canonical: path },
    openGraph: {
      title: `${title} | ${siteConfig.name}`,
      description,
      url: path,
      siteName: siteConfig.name,
      type: "website",
    },
  }
}

/**
 * Metadata for a directory detail page from its own read. A missing or
 * failing item gets a plain title; the page itself shows not-found or the error.
 */
export async function itemMetadata(
  load: () => Promise<{
    readonly name: string
    readonly description?: string | null
  }>,
  path: string,
  fallback: string
): Promise<Metadata> {
  try {
    const item = await load()
    return pageMetadata({
      title: item.name,
      description: item.description ?? fallback,
      path,
    })
  } catch {
    return { title: "Not found" }
  }
}
