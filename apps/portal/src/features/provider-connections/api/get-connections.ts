import "server-only"
import type { OffsetPage, PatientConnection } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"

export type Loaded<T> =
  { readonly status: "ok"; readonly value: T } | { readonly status: "error" }

/** The signed-in patient's connections, one page at a time. */
export async function getConnections(
  page: number
): Promise<Loaded<OffsetPage<PatientConnection>>> {
  try {
    const client = await createServerApiClient()
    const value = await client.healthcareNetwork.connections.list({
      page,
      perPage: 50,
    })
    return { status: "ok", value }
  } catch {
    return { status: "error" }
  }
}

/** One connection the patient is part of. */
export async function getConnection(
  id: string
): Promise<Loaded<PatientConnection>> {
  try {
    const client = await createServerApiClient()
    return {
      status: "ok",
      value: await client.healthcareNetwork.connections.getById(id),
    }
  } catch {
    return { status: "error" }
  }
}
