/** Static routes served by the public discovery application. */
const STATIC_ROUTES = [
  "",
  "/about",
  "/contact",
  "/faq",
  "/how-it-works",
  "/partners",
  "/organizations",
  "/packages",
  "/professionals",
  "/search",
  "/services",
  "/specialties",
  "/tests",
  "/privacy",
  "/terms",
] as const

export default function sitemap() {
  const base = process.env.NEXT_PUBLIC_APP_URL ?? "http://localhost:3000"
  const lastModified = new Date()
  return STATIC_ROUTES.map((route) => ({
    url: `${base}${route}`,
    lastModified,
    changeFrequency: "weekly" as const,
    priority: route === "" ? 1 : 0.7,
  }))
}
