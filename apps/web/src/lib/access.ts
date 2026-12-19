import "server-only"
import { can } from "@swastholink/permissions"
import { getSession } from "@/lib/auth/session"

export { getSession }

/** Hides or shows controls only; Laravel still decides each request. */
export async function canAccessWorkspace(
  workspaceId: string,
  capability: string
): Promise<boolean> {
  return can(await getSession(), workspaceId, capability)
}
