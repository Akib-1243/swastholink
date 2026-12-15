import { apiClient } from "@/lib/api/client"
import type { SessionSecurity } from "../types/session-security"

export async function getSessionSecurity(): Promise<SessionSecurity> {
  const [sessions, activity] = await Promise.all([
    apiClient.platform.auth.sessions(),
    apiClient.platform.auth.securityActivity(1, 15),
  ])
  return { sessions, activity: activity.data }
}
