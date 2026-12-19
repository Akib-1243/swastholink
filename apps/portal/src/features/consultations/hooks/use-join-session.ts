import { useMutation } from "@tanstack/react-query"
import { joinSession } from "../api/join-session"

export function useJoinSession(id: string) {
  return useMutation({ mutationFn: () => joinSession(id) })
}
