import type {
  DiagnosticTest,
  HealthcareService,
  Specialty,
} from "@swastholink/contracts"

export type DetailedCatalog = "specialty" | "test" | "service"
export type DetailedEntry = Specialty | DiagnosticTest | HealthcareService
