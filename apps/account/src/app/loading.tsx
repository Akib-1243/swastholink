import { Skeleton } from "@swastholink/ui/components/skeleton"

export default function AccountLoading() {
  return (
    <div className="mx-auto max-w-4xl space-y-4 p-6" aria-busy="true">
      <Skeleton className="h-8 w-48" />
      <Skeleton className="h-4 w-80" />
      <div className="grid gap-4 pt-4 md:grid-cols-2">
        <Skeleton className="h-36 w-full rounded-xl" />
        <Skeleton className="h-36 w-full rounded-xl" />
      </div>
    </div>
  )
}
