import {
  EmptyState,
  type EmptyStateProps,
} from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import type { ReactNode } from "react"
import { FilterSelect } from "./filter-select"
import { RecordTable } from "./record-table"
import { SectionCard } from "./section-card"

export interface RecordListProps {
  readonly title: string
  readonly description?: string
  readonly action?: ReactNode
  /** The label of the search box; leave out for a list without search. */
  readonly search?: string
  readonly filters?: readonly {
    readonly label: string
    readonly name: string
    readonly options: readonly string[]
  }[]
  readonly columns: readonly string[]
  readonly empty: EmptyStateProps
  /** The rows of the table. */
  readonly children?: ReactNode
}

/** A titled table with its search, filters and empty state. */
export function RecordList({
  title,
  description,
  action,
  search,
  filters = [],
  columns,
  empty,
  children,
}: RecordListProps) {
  return (
    <SectionCard title={title} description={description} action={action}>
      {search || filters.length > 0 ? (
        <div className="flex flex-wrap items-center gap-3">
          {search ? (
            <Input
              type="search"
              aria-label={search}
              placeholder={search}
              className="sm:max-w-sm sm:min-w-48 sm:flex-1"
            />
          ) : null}
          {filters.map((filter) => (
            <FilterSelect key={filter.name} {...filter} />
          ))}
        </div>
      ) : null}
      <RecordTable
        label={title}
        columns={columns}
        empty={<EmptyState {...empty} />}
      >
        {children}
      </RecordTable>
    </SectionCard>
  )
}
