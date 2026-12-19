import { useCallback } from "react"
import { useDirectory } from "@/hooks/use-directory"
import { getAppointments, getBookings } from "../api/get-oversight"

export function useAppointmentOversight(status?: string) {
  return useDirectory(
    useCallback((page: number) => getAppointments(page, status), [status])
  )
}

export function useBookingOversight(status?: string) {
  return useDirectory(
    useCallback((page: number) => getBookings(page, status), [status])
  )
}
