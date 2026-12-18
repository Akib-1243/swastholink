import { routes } from "@/config/routes"
import { DirectoryShell, type SearchParams } from "@/features/public-directory"
import { getTests } from "../api/get-tests"
import { TestCard } from "./test-card"

export function TestList({ searchParams }: { readonly searchParams: SearchParams }) {
  return (
    <DirectoryShell
      searchParams={searchParams}
      href={routes.discovery.tests}
      label="tests"
      load={(query) => getTests({ q: query.q, sort: query.sort, page: query.page, perPage: 12 })}
      itemKey={(item) => item.id}
      renderItem={(item, view) => <TestCard test={item} view={view} />}
    />
  )
}
