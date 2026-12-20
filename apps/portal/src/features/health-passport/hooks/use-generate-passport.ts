"use client"

import { useMutation } from "@tanstack/react-query"
import { useRouter } from "next/navigation"
import { generatePassport } from "../api/generate-passport"

export function useGeneratePassport(patientId: string) {
  const router = useRouter()
  return useMutation({
    mutationFn: () => generatePassport(patientId),
    onSuccess: () => router.refresh(),
  })
}
