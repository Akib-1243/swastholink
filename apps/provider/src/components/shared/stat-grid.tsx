import {
  StatCard,
  type StatCardProps,
} from "@swastholink/ui/components/stat-card"

/** Counts above a list. */
export function StatGrid({
  stats,
}: {
  readonly stats: readonly StatCardProps[]
}) {
  return (
    <div className="grid gap-4 sm:grid-cols-[repeat(auto-fit,minmax(12rem,1fr))]">
      {stats.map((stat) => (
        <StatCard key={stat.label} {...stat} />
      ))}
    </div>
  )
}
