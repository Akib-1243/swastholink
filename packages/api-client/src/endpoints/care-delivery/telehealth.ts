import type {
  CreateTelehealthSessionInput,
  TelehealthSession,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/care-delivery/telehealth"

export function createCareTelehealthEndpoints(transport: Transport) {
  return {
    create: (input: CreateTelehealthSessionInput) =>
      transport.post<TelehealthSession>(BASE_PATH, { body: input }),
    end: (id: string, version: number) =>
      transport.post<TelehealthSession>(`${resourcePath(BASE_PATH, id)}/end`, {
        body: { version },
      }),
    list: <T = unknown>(
      params: { status?: string; page?: number; perPage?: number } = {}
    ) => transport.get<T>(BASE_PATH, { query: params }),
    getById: (id: string) =>
      transport.get<TelehealthSession>(resourcePath(BASE_PATH, id)),
    /** Joins the call; the answer carries the room reference, given only here. */
    join: (id: string) =>
      transport.post<TelehealthSession & { roomRef: string }>(
        `${resourcePath(BASE_PATH, id)}/join`
      ),
  }
}
