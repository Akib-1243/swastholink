import { useQuery } from "@tanstack/react-query"
import { getPatientConnections } from "../api/get-patient-connections"

export function usePatientConnections() {
  return useQuery({
    queryKey: ["patient-connections"],
    queryFn: getPatientConnections,
  })
}
