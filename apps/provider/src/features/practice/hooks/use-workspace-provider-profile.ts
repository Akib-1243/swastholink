import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { getWorkspaceProviderProfile } from "../api/get-workspace-provider-profile"
import {
  saveWorkspaceProviderProfile,
  type WorkspaceProviderProfileInput,
} from "../api/save-workspace-provider-profile"

export function useWorkspaceProviderProfile(workspaceId: string) {
  return useQuery({
    queryKey: ["workspace-provider-profile", workspaceId],
    queryFn: () => getWorkspaceProviderProfile(workspaceId),
    enabled: Boolean(workspaceId),
  })
}

export function useSaveWorkspaceProviderProfile(workspaceId: string) {
  const queryClient = useQueryClient()
  return useMutation({
    mutationFn: (input: Omit<WorkspaceProviderProfileInput, "workspaceId">) =>
      saveWorkspaceProviderProfile({ ...input, workspaceId }),
    onSuccess: () =>
      queryClient.invalidateQueries({
        queryKey: ["workspace-provider-profile", workspaceId],
      }),
  })
}
