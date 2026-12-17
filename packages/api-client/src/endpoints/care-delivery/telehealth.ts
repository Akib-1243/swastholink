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
  }
}
