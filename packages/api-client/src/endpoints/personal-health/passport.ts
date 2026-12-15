import type { HealthPassport, HealthSectionName } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { patientViewPath } from "./views"

export function createPersonalHealthPassportEndpoints(transport: Transport) {
  return {
    /** Answers 404 until the patient has made one. */
    get(patientId: string): Promise<HealthPassport> {
      return transport.get<HealthPassport>(
        patientViewPath(patientId, "health-passport")
      )
    },

    /** For the patient. Holds every section when none is named. */
    generate(
      patientId: string,
      body: { sections?: HealthSectionName[] } = {}
    ): Promise<HealthPassport> {
      return transport.post<HealthPassport>(
        patientViewPath(patientId, "health-passport/generate"),
        { body }
      )
    },
  }
}
