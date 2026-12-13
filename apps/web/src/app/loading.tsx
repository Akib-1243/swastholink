import { Skeleton } from "@swastholink/ui/components/skeleton"
export default function Loading() {
  return (
    <main aria-busy="true" className="mx-auto w-full max-w-3xl space-y-4 p-6">
      <p className="text-muted-foreground" role="status">
        Loading…
      </p>
      <Skeleton className="h-8 w-1/3" />
      <Skeleton className="h-40 w-full" />
    </main>
  )
}
