import { useMutation } from "@tanstack/react-query"
import { confirmLink } from "../api/confirm-link"
import { readConfirmLink } from "../utils/read-confirm-link"

/** Completes the link in the URL fragment, then removes it. Resolves to its kind. */
export function useConfirmLink() {
  return useMutation({
    mutationFn: async (password: string) => {
      const link = readConfirmLink(window.location.hash)
      if (!link) throw new Error("Invalid link")
      await confirmLink(link, password)
      window.history.replaceState(null, "", window.location.pathname)
      return link.kind
    },
  })
}
