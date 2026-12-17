import "server-only"
import { createServerApiClient } from "@/lib/api/server"

export interface OfferingOption {
  readonly id: string
  readonly name: string
  readonly workspaceId: string
}

/**
 * The services a provider offers, for the booking form to choose from.
 */
export async function getOfferings(): Promise<
  readonly OfferingOption[] | null
> {
  const client = await createServerApiClient()
  const page = await client.healthcareAccess.offerings.list({
    page: 1,
    perPage: 50,
  })

  return page.data.map((offering) => ({
    id: offering.id,
    name: offering.name ?? "Service",
    workspaceId: offering.workspaceId,
  }))
}
