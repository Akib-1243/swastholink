import { useParams } from "next/navigation"

export function useWorkspaceId() {
  return useParams<{ workspaceId: string }>().workspaceId
}
