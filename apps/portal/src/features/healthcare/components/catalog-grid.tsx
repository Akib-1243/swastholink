import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Input } from "@swastholink/ui/components/input"
import { icons, type IconName } from "@swastholink/ui/icons"
import type { PublicPackage } from "@swastholink/contracts"
import { LoadError } from "@/components/common/load-error"
import { PagePager } from "@/components/common/page-pager"
import {
  getCatalog,
  type CatalogKind,
  type CatalogRows,
} from "../api/get-catalog"

const labels: Record<
  CatalogKind,
  { noun: string; icon: IconName; empty: string }
> = {
  specialties: {
    noun: "specialties",
    icon: "heart",
    empty: "No specialty matches your search.",
  },
  services: {
    noun: "services",
    icon: "clipboard",
    empty: "No published service matches your search.",
  },
  tests: {
    noun: "tests",
    icon: "flask",
    empty: "No published test matches your search.",
  },
  packages: {
    noun: "packages",
    icon: "package",
    empty: "No published package matches your search.",
  },
}

function packagePrice(row: PublicPackage) {
  if (!row.price) return null
  const amount = Number(row.price.amount)
  if (!Number.isFinite(amount)) return null
  return new Intl.NumberFormat("en-BD", {
    style: "currency",
    currency: row.price.currency,
    currencyDisplay: "narrowSymbol",
  }).format(amount)
}

function CatalogCard<K extends CatalogKind>({
  kind,
  row,
}: {
  readonly kind: K
  readonly row: CatalogRows[K]
}) {
  const Icon = icons[labels[kind].icon]
  const pkg = kind === "packages" ? (row as PublicPackage) : null
  const description =
    "description" in row && typeof row.description === "string"
      ? row.description
      : null
  const specimen =
    "specimenType" in row && typeof row.specimenType === "string"
      ? row.specimenType
      : null

  return (
    <Card className="h-full ui-feedback">
      <CardHeader>
        <span className="mb-3 flex size-11 items-center justify-center rounded-full bg-primary/10 text-primary">
          <Icon className="size-5" aria-hidden="true" />
        </span>
        <CardTitle className="text-base">{row.name}</CardTitle>
        {description ? (
          <CardDescription className="line-clamp-3">
            {description}
          </CardDescription>
        ) : null}
        {pkg?.provider.name ? (
          <CardDescription>By {pkg.provider.name}</CardDescription>
        ) : null}
      </CardHeader>
      {specimen || pkg ? (
        <CardContent className="space-y-2">
          {specimen ? (
            <Badge variant="outline">Sample: {specimen}</Badge>
          ) : null}
          {pkg && pkg.items.length > 0 ? (
            <ul className="space-y-1 text-sm text-muted-foreground">
              {pkg.items.slice(0, 4).map((item) => (
                <li key={`${item.kind}-${item.id}`} className="flex gap-2">
                  <icons.check
                    className="mt-0.5 size-4 shrink-0 text-primary"
                    aria-hidden="true"
                  />
                  <span>
                    {item.name}
                    {item.quantity > 1 ? ` × ${item.quantity}` : ""}
                  </span>
                </li>
              ))}
              {pkg.items.length > 4 ? (
                <li>and {pkg.items.length - 4} more</li>
              ) : null}
            </ul>
          ) : null}
        </CardContent>
      ) : null}
      {pkg ? (
        <CardFooter className="mt-auto justify-between">
          <span className="text-lg font-semibold tabular-nums">
            {packagePrice(pkg) ?? "Price on request"}
          </span>
        </CardFooter>
      ) : null}
    </Card>
  )
}

/** A searchable public catalogue as a card grid. */
export async function CatalogGrid({
  kind,
  page,
  q,
  basePath,
}: {
  readonly kind: CatalogKind
  readonly page: number
  readonly q?: string
  readonly basePath: string
}) {
  const label = labels[kind]
  const outcome = await getCatalog(kind, { page, q })

  return (
    <div className="space-y-6">
      <form
        role="search"
        action={basePath}
        className="flex max-w-xl items-center gap-2"
      >
        <Input
          name="q"
          type="search"
          defaultValue={q}
          placeholder={`Search ${label.noun}`}
          aria-label={`Search ${label.noun}`}
          maxLength={100}
        />
        <Button type="submit" className="shrink-0">
          <icons.search aria-hidden="true" />
          Search
        </Button>
      </form>
      {outcome.status === "error" ? (
        <LoadError what={`The ${label.noun}`} />
      ) : outcome.result.data.length === 0 ? (
        <Card>
          <EmptyState
            icon={label.icon}
            title={`No ${label.noun} found`}
            description={
              q ? label.empty : `No ${label.noun} are published yet.`
            }
          />
        </Card>
      ) : (
        <>
          <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {outcome.result.data.map((row) => (
              <li key={row.id} className="h-full">
                <CatalogCard kind={kind} row={row} />
              </li>
            ))}
          </ul>
          <PagePager
            basePath={basePath}
            meta={outcome.result.meta}
            query={{ q }}
          />
        </>
      )}
    </div>
  )
}
