import { apiClient } from "@/lib/api/client"

export async function updateProfile(name: string) {
  return (await apiClient.platform.auth.updateProfile(name)).identity
}
