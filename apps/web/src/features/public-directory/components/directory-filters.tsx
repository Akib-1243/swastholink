import { Button, ButtonLink } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { NativeSelect, NativeSelectOption } from "@swastholink/ui/components/native-select"
import { SearchBar } from "@swastholink/ui/components/search-bar"
import type { DirectoryFilterField, DirectoryQuery } from "../types/directory-query"
import { sortOptions } from "../utils/directory-options"

/**
 * A plain GET form, so filters stay in the address and work without
 * JavaScript. Submitting starts again at page 1.
 */
export function DirectoryFilters({
  href,
  label,
  query,
  fields = [],
}: {
  readonly href: string
  readonly label: string
  readonly query: DirectoryQuery
  readonly fields?: readonly DirectoryFilterField[]
}) {
  const filtered = Boolean(query.q) || query.sort !== "name" || fields.some((field) => query[field.name])
  return (
    <form action={href} role="search" aria-label={`Filter ${label}`} className="space-y-3">
      <SearchBar
        name="q"
        defaultValue={query.q ?? ""}
        aria-label={`Search ${label}`}
        placeholder={`Search ${label}`}
        maxLength={100}
      />
      <div className="flex flex-wrap items-end gap-3">
        {fields.map((field) => (
          <label key={field.name} className="flex min-w-40 flex-col gap-1 text-sm text-muted-foreground">
            {field.label}
            {field.kind === "select" ? (
              <NativeSelect name={field.name} defaultValue={query[field.name] ?? ""} className="w-full">
                <NativeSelectOption value="">{field.anyLabel}</NativeSelectOption>
                {field.options.map((option) => (
                  <NativeSelectOption key={option.value} value={option.value}>
                    {option.label}
                  </NativeSelectOption>
                ))}
              </NativeSelect>
            ) : (
              <Input name={field.name} defaultValue={query[field.name] ?? ""} placeholder={field.placeholder} maxLength={80} />
            )}
          </label>
        ))}
        <label className="flex min-w-40 flex-col gap-1 text-sm text-muted-foreground">
          Sort
          <NativeSelect name="sort" defaultValue={query.sort} className="w-full">
            {sortOptions.map((option) => (
              <NativeSelectOption key={option.value} value={option.value}>
                {option.label}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </label>
        <Button type="submit">Apply</Button>
        {filtered ? (
          <ButtonLink variant="ghost" href={href}>
            Clear
          </ButtonLink>
        ) : null}
      </div>
    </form>
  )
}
