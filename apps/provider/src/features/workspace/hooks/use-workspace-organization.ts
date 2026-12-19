"use client"

import { useQuery } from "@tanstack/react-query"
import { useParams } from "next/navigation"
import { providerRequests } from "../api/provider-requests"

interface WorkspaceResponse {
  readonly organizationId?: string | null
  readonly data?: { readonly organizationId?: string | null }
}

/**
 * The organization that owns the workspace in the URL, read from
 * `/api/v1/workspaces/{id}`. Organization-scoped resources (departments)
 * hang off this id.
 */
export function useWorkspaceOrganization() {
  const params = useParams<{ workspaceId?: string }>()
  const workspaceId = params?.workspaceId ?? ""
  return useQuery({
    queryKey: ["provider", "workspace-organization", workspaceId],
    enabled: workspaceId.length > 0,
    queryFn: async () => {
      const result = await providerRequests.get<WorkspaceResponse>(
        `/api/v1/workspaces/${encodeURIComponent(workspaceId)}`,
        { query: {} }
      )
      return result.organizationId ?? result.data?.organizationId ?? null
    },
  })
}
