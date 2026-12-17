import { useMutation, useQueryClient } from "@tanstack/react-query"
import type { DataSubjectRequestType } from "@swastholink/contracts"
import { createDataSubjectRequest } from "../api/privacy-actions"

/** Raises one request about the signed-in account's own data. */
export function useCreateDataSubjectRequest() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (body: {
      requestType: DataSubjectRequestType
      note?: string | null
    }) => createDataSubjectRequest(body),
    onSuccess: () => {
      void queryClient.invalidateQueries({
        queryKey: ["privacy", "data-subject-requests"],
      })
    },
  })
}
