import type { DiscoveryCategory } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { SearchBar } from "@swastholink/ui/components/search-bar"
import { routes } from "@/config/routes"

/** A GET form to `/search`, so it works without JavaScript and results keep their own address. */
export function SearchForm({
  q,
  category,
  size = "default",
}: {
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly size?: "default" | "large"
}) {
  return (
    <form action={routes.discovery.search} role="search" aria-label="Search SwasthoLink" className="flex w-full flex-col gap-2 sm:flex-row sm:items-center">
      <SearchBar
        name="q"
        defaultValue={q ?? ""}
        aria-label="Search professionals, organizations, services and tests"
        placeholder="Search doctors, hospitals, tests…"
        maxLength={100}
        className={size === "large" ? "h-14 flex-1 bg-card shadow-sm" : "flex-1"}
      />
      <Button
        type="submit"
        name={category ? "category" : undefined}
        value={category}
        size={size === "large" ? "lg" : "default"}
        className="rounded-full px-5"
      >
        Search
      </Button>
    </form>
  )
}
