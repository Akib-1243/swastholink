import { Button } from "@swastholink/ui/components/button"
import Form from "next/form"
import { SearchBar } from "@swastholink/ui/components/search-bar"
import type { DirectoryQuery } from "../types/directory-query"
import { HiddenFilters } from "./hidden-filters"

/**
 * The search box above a list. It keeps the other filters, sort and view,
 * and starts again at page 1.
 */
export function DirectoryFilters({
  href,
  label,
  query,
}: {
  readonly href: string
  readonly label: string
  /** The filters in the address, without those the page path holds. */
  readonly query: DirectoryQuery
}) {
  return (
    <Form
      action={href}
      role="search"
      aria-label={`Search ${label}`}
      className="flex items-center gap-2"
    >
      <SearchBar
        name="q"
        className="min-w-0 flex-1"
        defaultValue={query.q ?? ""}
        aria-label={`Search ${label}`}
        placeholder={`Search ${label} by name`}
        maxLength={100}
      />
      <HiddenFilters query={query} omit={["q"]} />
      <Button
        type="submit"
        size="lg"
        className="h-12 shrink-0 rounded-full px-4 sm:px-5"
      >
        Search
      </Button>
    </Form>
  )
}
