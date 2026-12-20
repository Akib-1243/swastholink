import { Container } from "@swastholink/ui/components/container"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import {
  CardGridSkeleton,
  LoadingRegion,
} from "@swastholink/ui/components/skeleton-patterns"

/** A featured row on the home page while it loads: heading, link and cards. */
export function FeaturedListSkeleton({
  label,
  columns = 3,
}: {
  readonly label: string
  readonly columns?: 3 | 4
}) {
  return (
    <Container size="xl" className="py-10">
      <LoadingRegion label={`Loading ${label}`} className="space-y-6">
        <div className="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
          <div className="space-y-2">
            <Skeleton className="h-7 w-48" />
            <Skeleton className="h-4 w-80 max-w-full" />
          </div>
          <Skeleton className="h-9 w-36 rounded-full" />
        </div>
        <CardGridSkeleton count={columns * 2} columns={columns} />
      </LoadingRegion>
    </Container>
  )
}
