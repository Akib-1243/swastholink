import { useQuery } from "@tanstack/react-query"
import {
  getDataRetentionRules,
  getDataSubjectRequests,
  getPrivacyPreferences,
} from "../api/get-privacy-records"

/** The privacy choices of the signed-in account. */
export function usePrivacyPreferences() {
  return useQuery({
    queryKey: ["privacy", "preferences"],
    queryFn: getPrivacyPreferences,
  })
}

/** The data-subject requests of the signed-in account. */
export function useDataSubjectRequests() {
  return useQuery({
    queryKey: ["privacy", "data-subject-requests"],
    queryFn: getDataSubjectRequests,
  })
}

/** How long each kind of data is kept. */
export function useDataRetentionRules() {
  return useQuery({
    queryKey: ["privacy", "data-retention"],
    queryFn: getDataRetentionRules,
  })
}
