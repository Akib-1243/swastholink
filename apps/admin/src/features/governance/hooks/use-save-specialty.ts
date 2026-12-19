import { useMutation } from "@tanstack/react-query"
import { saveSpecialty, type SaveSpecialtyInput } from "../api/save-specialty"

export function useSaveSpecialty() {
  return useMutation({
    mutationFn: (input: SaveSpecialtyInput) => saveSpecialty(input),
  })
}
