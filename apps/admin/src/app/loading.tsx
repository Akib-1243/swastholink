import { Skeleton } from "@swastholink/ui/components/skeleton"

export default function LocaleLoading() {
  return (
    <div role="status" aria-label="Loading" className="space-y-4 p-6">
      <Skeleton aria-hidden="true" className="h-8 w-48 max-w-full rounded-full" />
      <Skeleton aria-hidden="true" className="h-32 w-full rounded-3xl" />
      <Skeleton aria-hidden="true" className="h-24 w-full rounded-3xl" />
    </div>
  )
}
