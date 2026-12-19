import { apiClient } from "@/lib/api/client"

export type SaveSpecialtyInput =
  | {
      readonly operation: "create"
      readonly code: string
      readonly name: string
      readonly slug?: string
    }
  | {
      readonly operation: "update"
      readonly id: string
      readonly version: number
      readonly code: string
      readonly name: string
      readonly slug: string
      readonly status: "active" | "inactive"
    }

export function saveSpecialty(input: SaveSpecialtyInput) {
  if (input.operation === "create") {
    return apiClient.healthcareNetwork.specialties.create({
      code: input.code,
      name: input.name,
      slug: input.slug || undefined,
    })
  }
  return apiClient.healthcareNetwork.specialties.update(input.id, {
    code: input.code,
    name: input.name,
    slug: input.slug,
    status: input.status,
    version: input.version,
  })
}
