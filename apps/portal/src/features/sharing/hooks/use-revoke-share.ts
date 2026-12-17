import { useMutation } from "@tanstack/react-query"
import { revokeRecordShare } from "../api/share-actions"

export function useRevokeShare() {
  return useMutation({
    mutationFn: (shareId: string) => revokeRecordShare(shareId),
  })
}
