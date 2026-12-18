import type { PublicTest } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import { DirectoryCard } from "@/features/public-directory"

export function TestCard({ test }: { readonly test: PublicTest }) {
  return (
    <DirectoryCard
      href={slugRoute.test(test.slug)}
      title={test.name}
      icon="test-tube"
      tags={test.specimenType ? [`Specimen: ${test.specimenType}`] : []}
    />
  )
}
