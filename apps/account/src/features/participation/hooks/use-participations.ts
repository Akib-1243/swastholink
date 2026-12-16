import { useQuery } from "@tanstack/react-query"
import { getParticipations } from "../api/get-participations"

export function useParticipations() {
  return useQuery({ queryKey: ["participations"], queryFn: getParticipations })
}
