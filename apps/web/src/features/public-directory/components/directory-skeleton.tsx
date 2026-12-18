import { Container } from "@swastholink/ui/components/container"
import { Skeleton } from "@swastholink/ui/components/skeleton"

/** Grey stand-ins in the shape of a directory list while it loads. */
export function DirectorySkeleton() {
  return (
    <Container size="xl" className="space-y-6 py-8" aria-busy="true">
      <p role="status" className="sr-only">
        Loading results
      </p>
      <Skeleton className="h-4 w-48" />
      <Skeleton className="h-12 w-full rounded-full" />
      <div className="grid gap-8 lg:grid-cols-[15rem_minmax(0,1fr)]">
        <div className="hidden space-y-3 lg:block">
          {Array.from({ length: 6 }, (_, index) => (
            <Skeleton key={index} className="h-8 w-full" />
          ))}
        </div>
        <div className="space-y-4">
          <Skeleton className="h-8 w-full" />
          <ul className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            {Array.from({ length: 6 }, (_, index) => (
              <li key={index}>
                <Skeleton className="h-40 w-full rounded-xl" />
              </li>
            ))}
          </ul>
        </div>
      </div>
    </Container>
  )
}
