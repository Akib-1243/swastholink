import type { DiscoveryCategory } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { SearchBar } from "@swastholink/ui/components/search-bar"
import { cn } from "@swastholink/ui/lib/utils"
import Form from "next/form"
import { routes } from "@/config/routes"

/**
 * A GET form to `/search`, so it works without JavaScript and results keep
 * their own address. Next.js `Form` opens the results without a full reload. The input and the button share one elevated pill; on a
 * results page the chosen category travels with the submit button.
 */
export function SearchForm({
  q,
  category,
  size = "default",
}: {
  readonly q?: string
  readonly category?: DiscoveryCategory
  readonly size?: "default" | "large"
}) {
  const large = size === "large"
  return (
    <Form
      action={routes.discovery.search}
      role="search"
      aria-label="Search SwasthoLink"
      className={cn(
        "flex w-full items-center gap-1.5 rounded-full bg-card shadow-lg shadow-primary/10 transition-shadow focus-within:shadow-xl focus-within:shadow-primary/15",
        large ? "p-1.5 pl-3" : "p-1 pl-2.5"
      )}
    >
      <SearchBar
        name="q"
        defaultValue={q ?? ""}
        aria-label="Search professionals, organizations, services and tests"
        placeholder="Search doctors, hospitals, tests…"
        maxLength={100}
        className="h-12 min-w-0 flex-1 bg-transparent px-1 shadow-none focus-within:bg-transparent focus-within:shadow-none focus-within:ring-0 hover:bg-transparent hover:shadow-none"
      />
      <Button
        type="submit"
        name={category ? "category" : undefined}
        value={category}
        size={large ? "lg" : "default"}
        className={cn("shrink-0 rounded-full px-6", large && "h-12")}
      >
        Search
      </Button>
    </Form>
  )
}
