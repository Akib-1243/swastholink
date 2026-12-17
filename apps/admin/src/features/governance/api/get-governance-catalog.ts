import "server-only"
import { createServerApiClient } from "@/lib/api/server"

export type GovernanceCatalog =
  "professions" | "organizationTypes" | "specialties"

export async function getGovernanceCatalog(
  catalog: GovernanceCatalog,
  page: number
) {
  const client = await createServerApiClient()
  return client.healthcareNetwork[catalog].list({ page, perPage: 25 })
}
