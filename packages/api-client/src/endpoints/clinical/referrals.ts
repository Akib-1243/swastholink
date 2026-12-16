import type {
  ClinicalEntryDetails,
  ReferralContent,
  ReferralState,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/clinical/referrals"

type ReferralDetails = ClinicalEntryDetails<ReferralState>

/** A referral is cancelled, not corrected. The recipient sees it only with the patient's consent. */
export function createClinicalReferralsEndpoints(transport: Transport) {
  const { list, getById, create } = createClinicalEntryEndpoints<
    ReferralContent,
    ReferralState
  >(transport, BASE_PATH)
  const change = (
    id: string,
    step: string,
    body: { version: number; appointmentId?: string }
  ) =>
    transport.post<ReferralDetails>(`${resourcePath(BASE_PATH, id)}/${step}`, {
      body,
    })

  return {
    list,
    getById,
    create,
    /** The recipient accepts, and may name the visit it has booked. */
    accept: (id: string, version: number, appointmentId?: string) =>
      change(id, "accept", {
        version,
        ...(appointmentId ? { appointmentId } : {}),
      }),
    decline: (id: string, version: number) =>
      change(id, "decline", { version }),
    complete: (id: string, version: number) =>
      change(id, "complete", { version }),
    /** Only the workspace that sent it. */
    cancel: (id: string, version: number) => change(id, "cancel", { version }),
  }
}
