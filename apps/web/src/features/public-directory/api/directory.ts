import "server-only"
import { createServerClient } from "@swastholink/api-client/server"
import { serverRequestContext } from "@swastholink/auth/server"
import type {
  OffsetPage,
  ProfessionCode,
  HealthcareOrganizationType,
  PublicOrganization,
  PublicProfessional,
  PublicSpecialty,
  PublicService,
  PublicTest,
  PublicPackage,
} from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { serverRequestOptions } from "@/lib/api/server"
import {
  parseOrganizationType,
  parseProfession,
} from "../schemas/directory-filters"
import type {
  DirectoryCategory,
  DirectoryEntry,
} from "../types/directory-entry"

async function discoveryClient() {
  const { apiUrl, requestId } = await serverRequestOptions()
  const context = serverRequestContext({ apiUrl, requestId })
  return createServerClient(context.origin, { defaultHeaders: context.headers })
    .healthcareAccess.discovery
}

const label = (s: string) => s.replaceAll("_", " ")

function professional(row: PublicProfessional): DirectoryEntry {
  return {
    id: row.id,
    name: row.name,
    href: slugRoute.profession(row.professionCode, row.slug),
    facts: [
      { label: "Profession", value: label(row.professionCode) },
      ...row.specialties.map(({ name }) => ({
        label: "Specialty",
        value: name,
      })),
    ],
  }
}

function organization(row: PublicOrganization): DirectoryEntry {
  return {
    id: row.id,
    name: row.name,
    href: slugRoute.organizationType(row.organizationType, row.slug),
    facts: [
      { label: "Organization type", value: label(row.organizationType) },
      ...row.facilities.map((site) => ({
        label: "Facility",
        value: [site.name, site.address, site.city ?? site.district]
          .filter(Boolean)
          .join(", "),
      })),
    ],
  }
}

function specialty(row: PublicSpecialty): DirectoryEntry {
  return { id: row.id, name: row.name, href: slugRoute.specialty(row.slug) }
}

function service(row: PublicService): DirectoryEntry {
  return {
    id: row.id,
    name: row.name,
    href: slugRoute.service(row.slug),
    description: row.description,
  }
}

function test(row: PublicTest): DirectoryEntry {
  return {
    id: row.id,
    name: row.name,
    href: slugRoute.test(row.slug),
    facts: row.specimenType
      ? [{ label: "Specimen", value: row.specimenType }]
      : [],
  }
}

function healthcarePackage(row: PublicPackage): DirectoryEntry {
  return {
    id: row.id,
    name: row.name,
    href: slugRoute.package(row.slug),
    facts: [
      ...(row.provider.name
        ? [{ label: "Provider", value: row.provider.name }]
        : []),
      ...row.items.map((item) => ({
        label: item.kind,
        value: item.quantity + " × " + item.name,
      })),
    ],
  }
}

type ListOptions = { page: number; perPage: number; q?: string }
type Listed = (
  api: Awaited<ReturnType<typeof discoveryClient>>,
  options: ListOptions,
  filter?: string
) => Promise<OffsetPage<DirectoryEntry>>

function mapPage<T>(
  page: OffsetPage<T>,
  map: (row: T) => DirectoryEntry
): OffsetPage<DirectoryEntry> {
  return { data: page.data.map(map), meta: page.meta }
}

const lists: Record<DirectoryCategory, Listed> = {
  professionals: async (api, options, filter) =>
    mapPage(
      await api.professionals({
        ...options,
        profession: filter as ProfessionCode | undefined,
      }),
      professional
    ),
  organizations: async (api, options, filter) =>
    mapPage(
      await api.organizations({
        ...options,
        organizationType: filter as HealthcareOrganizationType | undefined,
      }),
      organization
    ),
  specialties: async (api, options) =>
    mapPage(await api.specialties(options), specialty),
  services: async (api, options) =>
    mapPage(await api.services(options), service),
  tests: async (api, options) => mapPage(await api.tests(options), test),
  packages: async (api, options) =>
    mapPage(await api.packages(options), healthcarePackage),
}

export async function listDirectory(
  category: DirectoryCategory,
  options: ListOptions,
  filter?: string
) {
  if (filter !== undefined) {
    if (category === "professionals" && !parseProfession(filter).success)
      return null
    if (category === "organizations" && !parseOrganizationType(filter).success)
      return null
  }
  return lists[category](await discoveryClient(), options, filter)
}

export async function getDirectoryEntry(
  category: DirectoryCategory,
  slug: string,
  filter?: string
) {
  const api = await discoveryClient()
  switch (category) {
    case "professionals":
      return filter && parseProfession(filter).success
        ? professional(await api.professional(filter, slug))
        : null
    case "organizations":
      return filter && parseOrganizationType(filter).success
        ? organization(await api.organization(filter, slug))
        : null
    case "specialties":
      return specialty(await api.specialty(slug))
    case "services":
      return service(await api.service(slug))
    case "tests":
      return test(await api.test(slug))
    case "packages":
      return healthcarePackage(await api.package(slug))
  }
}
