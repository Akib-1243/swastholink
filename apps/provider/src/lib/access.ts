import "server-only"
import { getSession } from "@swastholink/auth/server"
import { can } from "@swastholink/permissions"
export { getSession }
export async function canAccessWorkspace(
  workspaceId: string,
  capability: string
) {
  return can(await getSession(), workspaceId, capability)
}
