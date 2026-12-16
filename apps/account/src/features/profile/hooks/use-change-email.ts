import { useMutation } from "@tanstack/react-query"
import { changeEmail } from "../api/change-email"

export function useChangeEmail() {
  return useMutation({ mutationFn: changeEmail })
}
