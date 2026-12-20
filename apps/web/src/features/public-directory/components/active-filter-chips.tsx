import { XIcon } from "lucide-react"
import Link from "next/link"
import type {
  DirectoryFilterField,
  DirectoryFilterName,
  DirectoryQuery,
} from "../types/directory-query"
import { directoryHref } from "../utils/directory-options"

/**
 * The filters in use, each as a chip that removes it, and "Clear all".
 * Every chip is a link, so it works without JavaScript.
 */
export function ActiveFilterChips({
  href,
  query,
  fields,
}: {
  readonly href: string
  readonly query: DirectoryQuery
  readonly fields: readonly DirectoryFilterField[]
}) {
  const base = { q: query.q, sort: query.sort, view: query.view } as Record<
    string,
    string | undefined
  >
  for (const field of fields) base[field.name] = query[field.name]

  const chips: {
    readonly key: string
    readonly label: string
    readonly without: string
  }[] = []
  if (query.q)
    chips.push({
      key: "q",
      label: `“${query.q}”`,
      without: directoryHref(href, { ...base, q: undefined }),
    })
  for (const field of fields) {
    const value = query[field.name as DirectoryFilterName]
    if (!value) continue
    const shown =
      field.kind === "select"
        ? (field.options.find((option) => option.value === value)?.label ??
          value)
        : value
    chips.push({
      key: field.name,
      label: `${field.label}: ${shown}`,
      without: directoryHref(href, { ...base, [field.name]: undefined }),
    })
  }
  if (chips.length === 0) return null

  return (
    <div
      className="flex flex-wrap items-center gap-2"
      aria-label="Filters in use"
      role="group"
    >
      {chips.map((chip) => (
        <Link
          key={chip.key}
          href={chip.without}
          className="inline-flex h-8 items-center gap-1.5 rounded-full bg-secondary px-3 text-sm text-secondary-foreground shadow-sm shadow-foreground/5 outline-none hover:bg-secondary/80 focus-visible:ring-3 focus-visible:ring-ring/50"
        >
          {chip.label}
          <XIcon aria-hidden="true" className="size-3.5" />
          <span className="sr-only">Remove this filter</span>
        </Link>
      ))}
      <Link
        href={directoryHref(href, { view: query.view, sort: query.sort })}
        className="px-2 text-sm font-medium text-primary underline-offset-4 hover:underline"
      >
        Clear all
      </Link>
    </div>
  )
}
