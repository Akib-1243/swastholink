import { useMutation } from "@tanstack/react-query"
import { cancelAppointment, confirmAppointment } from "../api/appointment-actions"

export function useCancelAppointment() {
  return useMutation({
    mutationFn: ({ id, version }: { id: string; version: number }) =>
      cancelAppointment(id, version),
  })
}

export function useConfirmAppointment() {
  return useMutation({
    mutationFn: ({ id, version }: { id: string; version: number }) =>
      confirmAppointment(id, version),
  })
}
