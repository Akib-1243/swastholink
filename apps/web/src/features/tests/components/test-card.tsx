import type { PublicTest } from "@swastholink/contracts"
import { slugRoute } from "@/config/routes"
import {
  DirectoryCard,
  formatMoney,
  turnaroundLabel,
} from "@/features/public-directory"

export function TestCard({
  test,
  view = "grid",
}: {
  readonly test: PublicTest
  readonly view?: "grid" | "list"
}) {
  const price = formatMoney(test.priceFrom)
  const labs = test.offerings.length
  return (
    <DirectoryCard
      view={view}
      href={slugRoute.test(test.slug)}
      title={test.name}
      icon={test.isImaging ? "scan" : "test-tube"}
      label={
        test.isImaging
          ? "Imaging"
          : test.specimenType
            ? `${test.specimenType} sample`
            : undefined
      }
      description={test.preparation}
      tags={[
        test.homeCollection ? "Home sample" : null,
        turnaroundLabel(test.fastestTurnaroundHours)
          ? `Result ${turnaroundLabel(test.fastestTurnaroundHours)!.toLowerCase()}`
          : null,
      ].filter((tag): tag is string => Boolean(tag))}
      footer={
        <p className="flex flex-wrap items-baseline justify-between gap-2">
          <span>
            {labs === 0 ? "No labs yet" : `${labs} lab${labs === 1 ? "" : "s"}`}
          </span>
          {price ? (
            <span className="text-base font-semibold text-foreground">
              <span className="text-xs font-normal text-muted-foreground">
                from{" "}
              </span>
              {price}
            </span>
          ) : null}
        </p>
      }
    />
  )
}
