import type { PatientAccessGrant } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"
import type { ConsentTerms } from "./consent"

const BASE_PATH = "/api/v1/privacy/access-grants"

/** Who can open records today. The rules are those of consent. */
export function createPrivacyAccessGrantsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<PatientAccessGrant, { patientId?: string }>(
      transport,
      BASE_PATH
    ),

    /** Only the patient can do this. */
    create(
      body: ConsentTerms & { confirmed: true; requestId?: string }
    ): Promise<PatientAccessGrant> {
      return transport.post<PatientAccessGrant>(BASE_PATH, { body })
    },

    revoke(id: string): Promise<PatientAccessGrant> {
      return transport.post<PatientAccessGrant>(
        `${resourcePath(BASE_PATH, id)}/revoke`
      )
    },
  }
}
