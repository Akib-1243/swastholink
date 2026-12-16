/**
 * Canonical route table for the SwasthoLink discovery application.
 *
 * Keys are semantic names used throughout the UI; values are the concrete
 * paths served by the App Router. Dynamic segments are expressed as template
 * helpers so that callers never hand-build URLs.
 */
export const routes = {
  home: "/",

  public: {
    about: "/about",
    careers: "/careers",
    contact: "/contact",
    cookies: "/cookies",
    faq: "/faq",
    help: "/help",
    howItWorks: "/how-it-works",
    news: "/news",
    partners: "/partners",
    terms: "/terms",
    privacy: "/privacy",
    specialties: "/specialties",
    laboratories: "/tests",
  },

  discovery: {
    search: "/search",
    organizations: "/organizations",
    professionals: "/professionals",
    packages: "/packages",
    services: "/services",
    specialties: "/specialties",
    tests: "/tests",
  },
} as const

export type Routes = typeof routes
export type PublicRoute = (typeof routes)["public"][keyof typeof routes.public]
export type DiscoveryRoute =
  (typeof routes)["discovery"][keyof typeof routes.discovery]

/** Builds a detail path for a resource that is addressed by slug. */
export const slugRoute = {
  career: (slug: string) => `/careers/${encodeURIComponent(slug)}` as const,
  help: (slug: string) => `/help/${encodeURIComponent(slug)}` as const,
  news: (slug: string) => `/news/${encodeURIComponent(slug)}` as const,
  organizationCategory: (organizationType: string) =>
    `/organizations/${encodeURIComponent(organizationType)}` as const,
  organizationType: (organizationType: string, slug: string) =>
    `/organizations/${encodeURIComponent(organizationType)}/${encodeURIComponent(slug)}` as const,
  professionDirectory: (profession: string) =>
    `/professionals/${encodeURIComponent(profession)}` as const,
  profession: (profession: string, slug: string) =>
    `/professionals/${encodeURIComponent(profession)}/${encodeURIComponent(slug)}` as const,
  package: (slug: string) => `/packages/${encodeURIComponent(slug)}` as const,
  service: (slug: string) => `/services/${encodeURIComponent(slug)}` as const,
  specialty: (slug: string) =>
    `/specialties/${encodeURIComponent(slug)}` as const,
  test: (slug: string) => `/tests/${encodeURIComponent(slug)}` as const,
} as const
