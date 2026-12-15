import type { HealthProfile } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { patientViewPath } from "./views"

export function createPersonalHealthProfileEndpoints(transport: Transport) {
  return {
    get(patientId: string): Promise<HealthProfile> {
      return transport.get<HealthProfile>(
        patientViewPath(patientId, "health-profile")
      )
    },
  }
}
