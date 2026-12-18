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
