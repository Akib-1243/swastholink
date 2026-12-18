import type { ProfessionCode } from "@swastholink/contracts"
import { notFound } from "next/navigation"
import { routes, slugRoute } from "@/config/routes"
import {
  availabilityOptions,
  DirectoryShell,
  DirectoryTypeFilters,
  isProfession,
  professionalSortOptions,
  professionOptions,
  type DirectoryFilterField,
  type SearchParams,
} from "@/features/public-directory"
import { getProfessionals, getSpecialtyOptions } from "../api/get-professionals"
import { ProfessionalCard } from "./professional-card"

const PER_PAGE = 12

/** `/professionals` and `/professionals/[profession]`. An unknown profession is not found. */
export async function ProfessionalList({
  searchParams,
  profession,
}: {
  readonly searchParams: SearchParams
  readonly profession?: string
}) {
  if (profession !== undefined && !isProfession(profession)) notFound()
  const fixed = profession as ProfessionCode | undefined
  const href = fixed ? slugRoute.professionDirectory(fixed) : routes.discovery.professionals

  const specialties = await getSpecialtyOptions().catch(() => [])
  const fields: DirectoryFilterField[] = [
    { kind: "select", name: "available", label: "Availability", anyLabel: "Any time", options: availabilityOptions },
    ...(specialties.length > 0
      ? [{ kind: "select" as const, name: "specialty" as const, label: "Specialty", anyLabel: "All specialties", options: specialties }]
      : []),
  ]

  return (
    <DirectoryShell
      searchParams={searchParams}
      href={href}
      label="professionals"
      fields={fields}
      fixed={{ profession: fixed }}
      sorts={professionalSortOptions}
      intro={
        <DirectoryTypeFilters
          label="Professions"
          active={fixed}
          items={[
            { value: "", label: "All", href: routes.discovery.professionals },
            ...professionOptions.map((option) => ({
              value: option.value,
              label: option.label,
              href: slugRoute.professionDirectory(option.value),
            })),
          ]}
        />
      }
      load={(query) =>
        getProfessionals({
          q: query.q,
          sort: query.sort,
          page: query.page,
          perPage: PER_PAGE,
          profession: fixed,
          specialty: query.specialty,
          available: query.available,
        })
      }
      itemKey={(item) => item.id}
      renderItem={(item, view) => <ProfessionalCard professional={item} view={view} />}
    />
  )
}
