import { EmptyCard } from "@swastholink/ui/components/empty-card"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { StatCard } from "@swastholink/ui/components/stat-card"
import { useAccessGrants } from "../hooks/use-access-grants"
import { AccessGrantCard } from "./access-grant-card"

/** The access the signed-in patient granted, with the counts the server derived. */
export function AccessGrantList() {
  const { data, isPending, isError, refetch } = useAccessGrants()

  if (isPending) return <Skeleton className="h-40 w-full rounded-xl" />
  if (isError)
    return (
      <ErrorState
        description="Could not load the access you have granted."
        onRetry={() => void refetch()}
      />
    )

  const grants = data?.data ?? []

  return (
    <div className="space-y-4">
      <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Active" value={data?.counts.active ?? 0} />
        <StatCard label="Expired" value={data?.counts.expired ?? 0} />
        <StatCard label="Revoked" value={data?.counts.revoked ?? 0} />
        <StatCard label="Total" value={data?.counts.total ?? 0} />
      </div>

      {grants.length === 0 ? (
        <EmptyCard message="You have not granted access to anyone." />
      ) : (
        <div className="space-y-3">
          {grants.map((grant) => (
            <AccessGrantCard key={grant.id} grant={grant} />
          ))}
        </div>
      )}
    </div>
  )
}
