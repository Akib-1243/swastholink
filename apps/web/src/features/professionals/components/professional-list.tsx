import type { ProfessionCode } from "@swastholink/contracts"
import { notFound } from "next/navigation"
import { routes, slugRoute } from "@/config/routes"
import {
  DirectoryShell,
  DirectoryTypeFilters,
  isProfession,
  professionOptions,
  sortOptions,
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
  const href = fixed
    ? slugRoute.professionDirectory(fixed)
    : routes.discovery.professionals

  const specialties = await getSpecialtyOptions().catch(() => [])
  const fields: DirectoryFilterField[] = [
    {
      kind: "select",
      name: "available",
      label: "Available",
      anyLabel: "Any time",
      options: [
        { value: "today", label: "Today" },
        { value: "week", label: "This week" },
      ],
    },
    ...(specialties.length > 0
      ? [
          {
            kind: "select" as const,
            name: "specialty" as const,
            label: "Specialty",
            anyLabel: "All specialties",
            options: specialties,
          },
        ]
      : []),
    {
      kind: "select",
      name: "visitMode",
      label: "Visit type",
      anyLabel: "Any visit",
      options: [
        { value: "in_person", label: "In person" },
        { value: "video", label: "Video visit" },
        { value: "home", label: "At home" },
      ],
    },
    {
      kind: "select",
      name: "gender",
      label: "Gender",
      anyLabel: "Any",
      options: [
        { value: "female", label: "Female" },
        { value: "male", label: "Male" },
      ],
    },
    {
      kind: "select",
      name: "feeMax",
      label: "Fee up to",
      anyLabel: "Any fee",
      options: [500, 800, 1000, 1500, 2000].map((taka) => ({
        value: String(taka),
        label: `৳${taka.toLocaleString("en-IN")}`,
      })),
    },
    {
      kind: "text",
      name: "district",
      label: "Area",
      placeholder: "For example, Dhaka",
    },
  ]

  return (
    <DirectoryShell
      searchParams={searchParams}
      href={href}
      label="professionals"
      fields={fields}
      sorts={[{ value: "soonest", label: "Soonest free time" }, ...sortOptions]}
      fixed={{ profession: fixed }}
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
          visitMode: query.visitMode,
          gender: query.gender,
          feeMax: query.feeMax ? Number(query.feeMax) : undefined,
          district: query.district,
        })
      }
      itemKey={(item) => item.id}
      renderItem={(item, view) => (
        <ProfessionalCard professional={item} view={view} />
      )}
    />
  )
}
