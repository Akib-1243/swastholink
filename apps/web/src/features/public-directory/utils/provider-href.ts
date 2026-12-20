import { slugRoute } from "@/config/routes"

/** The public page of an offering's provider, or null when it has none. */
export function providerHref(provider: {
  readonly kind?: "organization" | "professional"
  readonly type: string | null
  readonly slug: string | null
}) {
  if (!provider.type || !provider.slug) return null
  return provider.kind === "professional"
    ? slugRoute.profession(provider.type, provider.slug)
    : slugRoute.organizationType(provider.type, provider.slug)
}
