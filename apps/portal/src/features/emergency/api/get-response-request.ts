import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import type { ResponseRequest } from "../types/response-request"

export type ResponseRequestResult =
  | { readonly status: "ok"; readonly request: ResponseRequest }
  | { readonly status: "error" }

/** One emergency request the signed-in person made or that was made for them. */
export async function getResponseRequest(
  id: string
): Promise<ResponseRequestResult> {
  try {
    const client = await createServerApiClient()
    const request = (await client.medicalResponse.responseRequests.getById(
      id
    )) as ResponseRequest
    return { status: "ok", request }
  } catch {
    return { status: "error" }
  }
}
