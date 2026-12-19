import { useMutation } from "@tanstack/react-query"
import {
  cancelAppointment,
  rescheduleAppointment,
  updateAppointment,
} from "../api/appointment-actions"
import type {
  EditAppointmentInput,
  RescheduleAppointmentInput,
} from "../schemas/change-appointment"

export function useCancelAppointment() {
  return useMutation({
    mutationFn: ({ id, reasonCode }: { id: string; reasonCode?: string }) =>
      cancelAppointment(id, reasonCode),
  })
}

export function useUpdateAppointment() {
  return useMutation({
    mutationFn: ({ id, ...input }: EditAppointmentInput & { id: string }) =>
      updateAppointment(id, input),
  })
}

export function useRescheduleAppointment() {
  return useMutation({
    mutationFn: ({
      id,
      ...input
    }: RescheduleAppointmentInput & { id: string }) =>
      rescheduleAppointment(id, input),
  })
}
