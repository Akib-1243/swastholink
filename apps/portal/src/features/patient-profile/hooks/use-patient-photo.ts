import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { getPatientPhoto, savePatientPhoto } from "../api/patient-photo"

export function usePatientPhoto(id: string) {
  const client = useQueryClient()
  const queryKey = ["patient-profile-photo", id] as const
  const photo = useQuery({
    queryKey,
    queryFn: () => getPatientPhoto(id),
    gcTime: 0,
  })
  const save = useMutation({
    mutationFn: (file: File | null) => savePatientPhoto(id, file),
    onSuccess: (data) => client.setQueryData(queryKey, data),
  })
  return { photo, save }
}
