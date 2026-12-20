import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import type { HealthcarePackage } from "@swastholink/contracts"
import { useMemo } from "react"
import { packagesApi } from "../api/packages"

const key = (workspaceId: string) =>
  ["provider", "packages", workspaceId] as const

export type NewPackage = Omit<
  Parameters<typeof packagesApi.create>[0],
  "workspaceId"
>

/** The package writes, bound to one workspace, so components never reach the API. */
export function usePackageCommands(workspaceId: string) {
  return useMemo(
    () => ({
      create: (body: NewPackage) =>
        packagesApi.create({ ...body, workspaceId }),
      setPublished: (item: HealthcarePackage, published: boolean) =>
        packagesApi.setPublished(item, published),
      archive: (item: HealthcarePackage) => packagesApi.archive(item),
      remove: (item: HealthcarePackage) => packagesApi.remove(item),
    }),
    [workspaceId]
  )
}

export function usePackages(workspaceId: string) {
  return useQuery({
    queryKey: key(workspaceId),
    queryFn: () => packagesApi.list(workspaceId),
    enabled: Boolean(workspaceId),
  })
}

/** Runs one package change and refreshes the list, whatever the outcome. */
export function usePackageAction(workspaceId: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (run: () => Promise<unknown>) => run(),
    onSettled: () => client.invalidateQueries({ queryKey: key(workspaceId) }),
  })
}

export function usePackageItemSearch(search: string) {
  return useQuery({
    queryKey: ["provider", "package-items", search],
    queryFn: () => packagesApi.searchItems(search),
    enabled: search.trim().length >= 2,
    staleTime: 60_000,
  })
}
