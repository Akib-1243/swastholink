import type { MetadataRoute } from "next"
import { helpTopics } from "@/features/marketing"

/**
 * Static routes served by the public discovery application. News, careers
 * detail pages and the draft legal pages stay out until they have content.
 */
const STATIC_ROUTES = [
  "",
  "/about",
  "/careers",
  "/contact",
  "/faq",
  "/help",
  "/how-it-works",
  "/partners",
  "/organizations",
  "/packages",
  "/professionals",
  "/search",
  "/services",
  "/specialties",
  "/tests",
] as const

export default function sitemap(): MetadataRoute.Sitemap {
  const base = process.env.NEXT_PUBLIC_APP_URL ?? "http://localhost:3000"
  const lastModified = new Date()
  return [
    ...STATIC_ROUTES.map((route) => ({
      url: `${base}${route}`,
      lastModified,
      changeFrequency: "weekly" as const,
      priority: route === "" ? 1 : 0.7,
    })),
    ...helpTopics.map((topic) => ({
      url: `${base}/help/${topic.slug}`,
      lastModified,
      changeFrequency: "monthly" as const,
      priority: 0.5,
    })),
  ]
}
