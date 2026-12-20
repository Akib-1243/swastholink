import { routes } from "@/config/routes"
import {
  DirectoryShell,
  DirectoryTypeFilters,
  directoryHref,
  type SearchParams,
} from "@/features/public-directory"
import { getPackages } from "../api/get-packages"
import { PackageCard } from "./package-card"

export function PackageList({
  searchParams,
}: {
  readonly searchParams: SearchParams
}) {
  return (
    <DirectoryShell
      searchParams={searchParams}
      href={routes.discovery.packages}
      label="packages"
      intro={
        <DirectoryTypeFilters
          label="Popular checks"
          items={[
            { value: "", label: "All", href: routes.discovery.packages },
            {
              value: "diabetes",
              label: "Diabetes",
              href: directoryHref(routes.discovery.packages, { q: "diabetes" }),
            },
            {
              value: "heart",
              label: "Heart",
              href: directoryHref(routes.discovery.packages, { q: "heart" }),
            },
            {
              value: "women",
              label: "Women",
              href: directoryHref(routes.discovery.packages, {
                gender: "female",
              }),
            },
            {
              value: "seniors",
              label: "Seniors",
              href: directoryHref(routes.discovery.packages, { age: "60" }),
            },
            {
              value: "yearly",
              label: "Yearly check",
              href: directoryHref(routes.discovery.packages, {
                q: "full body",
              }),
            },
          ]}
        />
      }
      fields={[
        {
          kind: "select",
          name: "gender",
          label: "For",
          anyLabel: "Anyone",
          options: [
            { value: "female", label: "Women" },
            { value: "male", label: "Men" },
          ],
        },
        {
          kind: "text",
          name: "age",
          label: "Age",
          placeholder: "For example, 45",
        },
        {
          kind: "select",
          name: "homeCollection",
          label: "Home sample",
          anyLabel: "Any",
          options: [{ value: "1", label: "Sample taken at home" }],
        },
      ]}
      load={(query) =>
        getPackages({
          q: query.q,
          sort: query.sort,
          page: query.page,
          perPage: 12,
          gender: query.gender,
          age: query.age ? Number(query.age) : undefined,
          homeCollection: query.homeCollection === "1",
        })
      }
      itemKey={(item) => item.id}
      renderItem={(item, view) => (
        <PackageCard healthPackage={item} view={view} />
      )}
    />
  )
}
