import type {
  DiagnosticTestDetailsInput,
  HealthcareServiceDetailsInput,
  SpecialtyDetailsInput,
} from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"
import type { DetailedCatalog, DetailedEntry } from "../types/catalog-details"

function clientFor(kind: DetailedCatalog) {
  if (kind === "specialty") {
    return apiClient.healthcareNetwork.specialties
  }
  if (kind === "test") {
    return apiClient.diagnostics.tests
  }
  return apiClient.healthcareAccess.services
}

export function searchCatalog(kind: DetailedCatalog, search: string) {
  return clientFor(kind)
    .list({ search: search || undefined, perPage: 20 })
    .then((page) => page.data as readonly DetailedEntry[])
}

export function saveCatalogDetails(
  kind: DetailedCatalog,
  entry: DetailedEntry,
  details:
    | SpecialtyDetailsInput
    | DiagnosticTestDetailsInput
    | HealthcareServiceDetailsInput
): Promise<DetailedEntry> {
  switch (kind) {
    case "specialty":
      return apiClient.healthcareNetwork.specialties.update(entry.id, {
        ...(details as SpecialtyDetailsInput),
        version: entry.version,
      })
    case "test":
      return apiClient.diagnostics.tests.update(entry.id, {
        ...(details as DiagnosticTestDetailsInput),
        version: entry.version,
      })
    case "service":
      return apiClient.healthcareAccess.services.update(entry.id, {
        ...(details as HealthcareServiceDetailsInput),
        version: entry.version,
      })
  }
}
