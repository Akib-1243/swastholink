import type { AccountDevice } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The account's trusted, untrusted, and non-revoked devices. */
export async function getDevices(): Promise<readonly AccountDevice[]> {
  return (await apiClient.platform.auth.devices()).data
}

/** Removes the device and signs it out. The server requires a recent password confirmation. */
export async function removeDevice(id: string): Promise<void> {
  await apiClient.platform.auth.removeDevice(id)
}

export function confirmPassword(password: string) {
  return apiClient.platform.auth.confirmPassword(password)
}
