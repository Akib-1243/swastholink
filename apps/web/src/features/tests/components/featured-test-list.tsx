import { routes } from "@/config/routes"
import { FeaturedDirectoryList } from "@/features/public-directory"
import { getTests } from "../api/get-tests"
import { TestCard } from "./test-card"

/** A few lab tests and scans for the home page; hidden when none are published. */
export function FeaturedTestList({
  title = "Lab tests and scans",
  description = "Compare prices and result times across labs, and book a home sample where offered.",
}: {
  readonly title?: string
  readonly description?: string
} = {}) {
  return (
    <FeaturedDirectoryList
      title={title}
      description={description}
      href={routes.discovery.tests}
      linkLabel="All tests"
      columns={4}
      load={async () => (await getTests({ perPage: 4, sort: "name" })).data}
      itemKey={(item) => item.id}
      renderItem={(item) => <TestCard test={item} />}
    />
  )
}
