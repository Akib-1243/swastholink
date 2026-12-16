import type { AccountIdentity } from "@swastholink/contracts"
import { useSubmit } from "@/hooks/use-submit"
import { updateProfile } from "../api/update-profile"

export function useUpdateProfile(onSaved: (profile: AccountIdentity) => void) {
  return useSubmit(updateProfile, {
    fallback: "Unable to save profile.",
    onSuccess: onSaved,
  })
}
