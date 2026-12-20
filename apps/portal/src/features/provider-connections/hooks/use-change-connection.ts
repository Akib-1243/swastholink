import { useMutation } from "@tanstack/react-query"
import {
  changeConnection,
  type ConnectionStep,
} from "../api/connection-actions"

export function useChangeConnection(id: string) {
  return useMutation({
    mutationFn: (step: ConnectionStep) => changeConnection(id, step),
  })
}
