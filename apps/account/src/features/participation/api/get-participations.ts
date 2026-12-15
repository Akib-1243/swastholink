import type { AccountParticipation } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export function getParticipations(): Promise<readonly AccountParticipation[]> {
  return apiClient.platform.identity.participations()
}
