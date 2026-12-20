import type {
  HealthcareOrganization,
  Professional,
  ProfessionalDetailsInput,
} from "@swastholink/contracts"
import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import {
  getMyProfessional,
  getWorkspaceOrganization,
  saveOrganizationDetails,
  saveProfessionalDetails,
} from "../api/practice-details"

export function useMyProfessional() {
  return useQuery({ queryKey: ["my-professional"], queryFn: getMyProfessional })
}

export function useSaveProfessionalDetails() {
  const queryClient = useQueryClient()
  return useMutation({
    mutationFn: ({
      professional,
      details,
    }: {
      professional: Professional
      details: ProfessionalDetailsInput
    }) => saveProfessionalDetails(professional, details),
    onSuccess: (saved) => queryClient.setQueryData(["my-professional"], saved),
  })
}

export function useWorkspaceOrganization(workspaceId: string) {
  return useQuery({
    queryKey: ["workspace-organization", workspaceId],
    queryFn: () => getWorkspaceOrganization(workspaceId),
    enabled: Boolean(workspaceId),
  })
}

export function useSaveOrganizationDetails(workspaceId: string) {
  const queryClient = useQueryClient()
  return useMutation({
    mutationFn: ({
      organization,
      details,
    }: {
      organization: HealthcareOrganization
      details: { summary: string | null; ambulanceAvailable: boolean }
    }) => saveOrganizationDetails(organization, details),
    onSuccess: (saved) =>
      queryClient.setQueryData(["workspace-organization", workspaceId], saved),
  })
}
