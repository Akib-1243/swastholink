import type {
  PackageDetailsInput,
  PackageItemInput,
} from "@swastholink/api-client"
import type { HealthcarePackage, Money } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

const packages = apiClient.healthcareAccess.packages

export const packagesApi = {
  list: (
    workspaceId: string,
    status?: HealthcarePackage["publicationStatus"]
  ) =>
    packages
      .list({ workspaceId, publicationStatus: status, perPage: 100 })
      .then((page) => page.data),
  create: (
    body: {
      workspaceId: string
      name: string
      price: Money | null
      items: readonly PackageItemInput[]
    } & PackageDetailsInput
  ) => packages.create(body),
  setPublished: (item: HealthcarePackage, published: boolean) =>
    packages.update(item.id, {
      version: item.version,
      publicationStatus: published ? "published" : "draft",
    }),
  archive: (item: HealthcarePackage) => packages.archive(item.id, item.version),
  remove: (item: HealthcarePackage) =>
    packages.deleteDraft(item.id, item.version),
  /** Active catalogue tests and services matching a word, for the item picker. */
  searchItems: async (search: string) => {
    const [tests, services] = await Promise.all([
      apiClient.diagnostics.tests.list({
        search,
        status: "active",
        perPage: 10,
      }),
      apiClient.healthcareAccess.services.list({
        search,
        status: "active",
        perPage: 10,
      }),
    ])
    return [
      ...tests.data.map((test) => ({
        kind: "test" as const,
        id: test.id,
        name: test.name,
      })),
      ...services.data.map((service) => ({
        kind: "service" as const,
        id: service.id,
        name: service.name,
      })),
    ]
  },
}
