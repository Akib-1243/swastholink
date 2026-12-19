import { Card } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@swastholink/ui/components/table"
import type { IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import type * as React from "react"

export interface RecordColumn<T> {
  readonly header: string
  readonly cell: (row: T) => React.ReactNode
  readonly className?: string
}

/**
 * A list of records as a table on wide screens and as stacked cards on phones.
 * The first column links to the record when `href` is given.
 */
export function RecordTable<T extends { readonly id: string }>({
  label,
  rows,
  columns,
  href,
  empty,
}: {
  readonly label: string
  readonly rows: readonly T[]
  readonly columns: readonly RecordColumn<T>[]
  readonly href?: (row: T) => string
  readonly empty: {
    readonly icon: IconName
    readonly title: string
    readonly description: string
    readonly action?: React.ReactNode
  }
}) {
  if (rows.length === 0) {
    return (
      <Card>
        <EmptyState {...empty} />
      </Card>
    )
  }

  const first = (row: T) => {
    const content = columns[0]?.cell(row)
    const target = href?.(row)
    return target ? (
      <Link
        href={target}
        className="font-medium text-primary underline-offset-4 hover:underline"
      >
        {content}
      </Link>
    ) : (
      <span className="font-medium">{content}</span>
    )
  }

  return (
    <>
      <Card className="hidden py-0 md:block">
        <Table aria-label={label}>
          <TableHeader>
            <TableRow>
              {columns.map((column) => (
                <TableHead key={column.header} className={column.className}>
                  {column.header}
                </TableHead>
              ))}
            </TableRow>
          </TableHeader>
          <TableBody>
            {rows.map((row) => (
              <TableRow key={row.id}>
                {columns.map((column, index) => (
                  <TableCell key={column.header} className={column.className}>
                    {index === 0 ? first(row) : column.cell(row)}
                  </TableCell>
                ))}
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </Card>
      <ul aria-label={label} className="space-y-3 md:hidden">
        {rows.map((row) => (
          <li key={row.id}>
            <Card size="sm" className="px-4">
              <div className="text-base">{first(row)}</div>
              <dl className="grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                {columns.slice(1).map((column) => (
                  <div key={column.header} className={cn("min-w-0")}>
                    <dt className="text-muted-foreground">{column.header}</dt>
                    <dd className="truncate">{column.cell(row)}</dd>
                  </div>
                ))}
              </dl>
            </Card>
          </li>
        ))}
      </ul>
    </>
  )
}
