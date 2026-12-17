import type {
  ClinicalSafetyCase,
  CreateClinicalSafetyCaseRequest,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/governance/clinical-safety"

type CaseFilters = { workspaceId?: string; status?: string }

export function createGovernanceClinicalSafetyEndpoints(transport: Transport) {
  const step = (id: string, name: string, body: object) =>
    transport.post<ClinicalSafetyCase>(
      `${resourcePath(BASE_PATH, id)}/${name}`,
      { body }
    )

  return {
    ...createResourceReader<ClinicalSafetyCase, CaseFilters>(
      transport,
      BASE_PATH
    ),

    create(body: CreateClinicalSafetyCaseRequest): Promise<ClinicalSafetyCase> {
      return transport.post<ClinicalSafetyCase>(BASE_PATH, { body })
    },

    /** `mitigation` replaces the one written before, and is required when there is none. */
    submit: (id: string, version: number, mitigation?: string) =>
      step(id, "submit", { version, mitigation }),
    approve: (id: string, version: number) => step(id, "approve", { version }),
    close: (id: string, version: number) => step(id, "close", { version }),
  }
}
