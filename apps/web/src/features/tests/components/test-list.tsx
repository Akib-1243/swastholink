import { routes } from "@/config/routes"
import { DirectoryShell, type SearchParams } from "@/features/public-directory"
import { getTests } from "../api/get-tests"
import { TestCard } from "./test-card"

export function TestList({
  searchParams,
}: {
  readonly searchParams: SearchParams
}) {
  return (
    <DirectoryShell
      searchParams={searchParams}
      href={routes.discovery.tests}
      label="tests"
      fields={[
        {
          kind: "select",
          name: "kind",
          label: "Sample or scan",
          anyLabel: "All tests",
          options: [
            { value: "blood", label: "Blood" },
            { value: "urine", label: "Urine" },
            { value: "stool", label: "Stool" },
            { value: "saliva", label: "Saliva" },
            { value: "imaging", label: "Imaging and scans" },
          ],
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
        getTests({
          q: query.q,
          sort: query.sort,
          page: query.page,
          perPage: 12,
          kind: query.kind,
          homeCollection: query.homeCollection === "1",
        })
      }
      itemKey={(item) => item.id}
      renderItem={(item, view) => <TestCard test={item} view={view} />}
    />
  )
}
