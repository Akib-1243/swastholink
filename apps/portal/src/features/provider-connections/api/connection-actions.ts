import type { PatientConnection } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export type ConnectionStep = "accept" | "reject" | "disconnect"

/** Answers or ends a connection. The server checks the patient is part of it. */
export function changeConnection(
  id: string,
  step: ConnectionStep
): Promise<PatientConnection> {
  const connections = apiClient.healthcareNetwork.connections
  return step === "accept"
    ? connections.accept(id)
    : step === "reject"
      ? connections.reject(id)
      : connections.disconnect(id)
}
