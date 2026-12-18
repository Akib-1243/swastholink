import type { PublicTest } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"

export function TestCard({
  test,
  view = "grid",
}: {
  readonly test: PublicTest
  readonly view?: "grid" | "list"
}) {
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.test(test.slug)}
      title={test.name}
      icon="test-tube"
      tags={test.specimenType ? [`Specimen: ${test.specimenType}`] : []}
    />
  )
}
