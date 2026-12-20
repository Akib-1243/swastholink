"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import {
  getShrStatus,
  listShrSubmissions,
  retryShrSubmission,
} from "../api/shr-connector"

const KEY = ["interoperability", "shr"] as const

export function useShrStatus() {
  return useQuery({ queryKey: [...KEY, "status"], queryFn: getShrStatus })
}

export function useShrSubmissions() {
  return useQuery({
    queryKey: [...KEY, "submissions"],
    queryFn: listShrSubmissions,
  })
}

export function useRetryShrSubmission() {
  const client = useQueryClient()
  return useMutation({
    mutationFn: retryShrSubmission,
    onSuccess: () => {
      void client.invalidateQueries({ queryKey: KEY })
    },
  })
}
