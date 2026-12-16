import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@swastholink/ui/components/table"
import type { ReactNode } from "react"

/** A table of records. `children` are its rows; `empty` shows when there are none. */
export function RecordTable({
  label,
  columns,
  empty,
  children,
}: {
  readonly label: string
  readonly columns: readonly string[]
  readonly empty: ReactNode
  readonly children?: ReactNode
}) {
  return (
    <Table aria-label={label}>
      <TableHeader>
        <TableRow>
          {columns.map((column) => (
            <TableHead key={column}>{column}</TableHead>
          ))}
        </TableRow>
      </TableHeader>
      <TableBody>
        {children ?? (
          <TableRow className="hover:bg-transparent">
            <TableCell
              colSpan={columns.length}
              className="p-0 whitespace-normal"
            >
              {empty}
            </TableCell>
          </TableRow>
        )}
      </TableBody>
    </Table>
  )
}
