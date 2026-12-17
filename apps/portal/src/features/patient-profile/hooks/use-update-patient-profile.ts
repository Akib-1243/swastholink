import { useMutation } from "@tanstack/react-query"
import { updatePatientProfile } from "../api/update-patient-profile"

export function useUpdatePatientProfile() {
  return useMutation({ mutationFn: updatePatientProfile })
}
