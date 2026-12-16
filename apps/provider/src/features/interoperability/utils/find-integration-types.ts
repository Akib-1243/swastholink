import type { IntegrationType } from "../types/integration-type"

export function findIntegrationTypes(
  types: readonly IntegrationType[],
  search: string,
  category: string | null
) {
  const text = search.trim().toLowerCase()
  return types.filter(
    (type) =>
      (category === null || type.category === category) &&
      `${type.name} ${type.description}`.toLowerCase().includes(text)
  )
}
