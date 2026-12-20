import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { saveCatalogDetails, searchCatalog } from "../api/catalog-details"
import type { DetailedCatalog, DetailedEntry } from "../types/catalog-details"

export function useCatalogSearch(kind: DetailedCatalog, search: string) {
  return useQuery({
    queryKey: ["admin", "catalog-details", kind, search],
    queryFn: () => searchCatalog(kind, search),
  })
}

export function useSaveCatalogDetails(kind: DetailedCatalog) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: ({
      entry,
      details,
    }: {
      entry: DetailedEntry
      details: Parameters<typeof saveCatalogDetails>[2]
    }) => saveCatalogDetails(kind, entry, details),
    onSuccess: () =>
      client.invalidateQueries({
        queryKey: ["admin", "catalog-details", kind],
      }),
  })
}
