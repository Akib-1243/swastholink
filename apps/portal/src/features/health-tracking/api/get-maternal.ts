import "server-only"
import { ApiError } from "@swastholink/api-client"
import type { MaternalHealthEpisode, OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { HEALTH_PLANS_PER_PAGE } from "../utils/health-plans-display"

export type MaternalEpisodesResult =
  | {
      readonly status: "ok"
      readonly result: OffsetPage<MaternalHealthEpisode>
    }
  | { readonly status: "error" }

export type MaternalEpisodeResult =
  | { readonly status: "ok"; readonly result: MaternalHealthEpisode }
  | { readonly status: "not_found" }
  | { readonly status: "error" }

/** The signed-in patient's own maternal health episodes. */
export async function getMaternalEpisodes(params: {
  page: number
}): Promise<MaternalEpisodesResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.personalHealth.maternal.list({
      patientId,
      page: params.page,
      perPage: HEALTH_PLANS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** One maternal health episode of the signed-in patient. */
export async function getMaternalEpisode(
  episodeId: string
): Promise<MaternalEpisodeResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.personalHealth.maternal.getById(episodeId)
    return result.patientId === patientId
      ? { status: "ok", result }
      : { status: "not_found" }
  } catch (error) {
    return error instanceof ApiError && error.status === 404
      ? { status: "not_found" }
      : { status: "error" }
  }
}
