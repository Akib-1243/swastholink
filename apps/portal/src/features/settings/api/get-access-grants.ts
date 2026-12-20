import "server-only"
import type { OffsetPage, PatientAccessGrant } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"

export type Loaded<T> =
  { readonly status: "ok"; readonly value: T } | { readonly status: "error" }

/** The access the signed-in patient has granted to providers. */
export async function getAccessGrants(
  page: number
): Promise<Loaded<OffsetPage<PatientAccessGrant>>> {
  try {
    const client = await createServerApiClient()
    return {
      status: "ok",
      value: await client.privacy.accessGrants.list({ page, perPage: 20 }),
    }
  } catch {
    return { status: "error" }
  }
}

/** One grant the patient gave. */
export async function getAccessGrant(
  id: string
): Promise<Loaded<PatientAccessGrant>> {
  try {
    const client = await createServerApiClient()
    return {
      status: "ok",
      value: await client.privacy.accessGrants.getById(id),
    }
  } catch {
    return { status: "error" }
  }
}
