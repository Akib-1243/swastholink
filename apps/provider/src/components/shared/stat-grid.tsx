import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import {
  StatCard,
  type StatCardProps,
} from "@swastholink/ui/components/stat-card"

/** Counts above a list, revealed in sequence with a small stagger. */
export function StatGrid({
  stats,
}: {
  readonly stats: readonly StatCardProps[]
}) {
  return (
    <MotionList
      as="div"
      className="grid gap-4 sm:grid-cols-[repeat(auto-fit,minmax(12rem,1fr))]"
    >
      {stats.map((stat) => (
        <MotionItem key={stat.label} as="div" className="h-full">
          <StatCard className="h-full" {...stat} />
        </MotionItem>
      ))}
    </MotionList>
  )
}
