import type { AccountCapability } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The permissions the server derives for the signed-in account. */
export async function getCapabilities(): Promise<readonly AccountCapability[]> {
  return apiClient.platform.identity.capabilities()
}
