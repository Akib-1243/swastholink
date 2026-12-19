import "server-only"
import type {
  OffsetPage,
  PublicPackage,
  PublicService,
  PublicSpecialty,
  PublicTest,
  TelehealthSession,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"

export const CATALOG_PER_PAGE = 24

export type CatalogKind = "specialties" | "services" | "tests" | "packages"

export interface CatalogRows {
  specialties: PublicSpecialty
  services: PublicService
  tests: PublicTest
  packages: PublicPackage
}

export type Loaded<T> =
  | { readonly status: "ok"; readonly result: OffsetPage<T> }
  | { readonly status: "error" }

/** One page of a public catalogue, optionally narrowed by a search term. */
export async function getCatalog<K extends CatalogKind>(
  kind: K,
  params: { page: number; q?: string }
): Promise<Loaded<CatalogRows[K]>> {
  try {
    const client = await createServerApiClient()
    const query = { page: params.page, perPage: CATALOG_PER_PAGE, q: params.q }
    const discovery = client.healthcareAccess.discovery
    const result = (await discovery[kind](query)) as unknown as OffsetPage<
      CatalogRows[K]
    >
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** The signed-in patient's own video sessions, newest first. */
export async function getTelehealthSessions(
  page: number
): Promise<Loaded<TelehealthSession>> {
  try {
    const client = await createServerApiClient()
    const result = await client.careDelivery.telehealth.list<
      OffsetPage<TelehealthSession>
    >({ page, perPage: 20 })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
