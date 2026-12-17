import type {
  AcceptClinicalDecisionReviewInput,
  ClinicalDecisionReview,
  RejectClinicalDecisionReviewInput,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/clinical/clinical-decision-support"

export function createClinicalDecisionSupportEndpoints(transport: Transport) {
  return {
    accept: (id: string, input: AcceptClinicalDecisionReviewInput) =>
      transport.post<ClinicalDecisionReview>(
        `${resourcePath(BASE_PATH, id)}/accept`,
        { body: input },
      ),
    reject: (id: string, input: RejectClinicalDecisionReviewInput) =>
      transport.post<ClinicalDecisionReview>(
        `${resourcePath(BASE_PATH, id)}/reject`,
        { body: input },
      ),
  }
}
