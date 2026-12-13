export const discoveryCategories = [
  "professionals",
  "organizations",
  "specialties",
  "services",
  "tests",
  "packages",
] as const

export type DiscoveryCategory = (typeof discoveryCategories)[number]

export interface DiscoveryQuery {
  readonly q?: string
  readonly category?: DiscoveryCategory
}

export interface DiscoveryItem {
  readonly id: string
  readonly category: DiscoveryCategory
  readonly slug?: string
  readonly title: string
  readonly description: string
}

export interface DiscoveryResponse {
  readonly mode: "synthetic" | "live"
  readonly items: readonly DiscoveryItem[]
}

export function isDiscoveryCategory(
  value: unknown
): value is DiscoveryCategory {
  return (
    typeof value === "string" &&
    (discoveryCategories as readonly string[]).includes(value)
  )
}

export function parseDiscoveryResponse(value: unknown): DiscoveryResponse {
  if (typeof value !== "object" || value === null) {
    throw new Error("Invalid discovery response")
  }
  const record = value as Record<string, unknown>
  const mode = record.mode
  if (mode !== "synthetic" && mode !== "live") {
    throw new Error("Invalid discovery mode")
  }
  if (!Array.isArray(record.items)) {
    throw new Error("Invalid discovery items")
  }
  const items: DiscoveryItem[] = record.items.map((raw) => {
    if (typeof raw !== "object" || raw === null) {
      throw new Error("Invalid discovery item")
    }
    const item = raw as Record<string, unknown>
    if (
      typeof item.id !== "string" ||
      !isDiscoveryCategory(item.category) ||
      typeof item.title !== "string" ||
      typeof item.description !== "string"
    ) {
      throw new Error("Malformed discovery item")
    }
    return {
      id: item.id,
      category: item.category,
      ...(typeof item.slug === "string" ? { slug: item.slug } : {}),
      title: item.title,
      description: item.description,
    }
  })

  return { mode, items }
}
