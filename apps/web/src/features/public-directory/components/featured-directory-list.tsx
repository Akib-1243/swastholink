import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import { Section } from "@swastholink/ui/components/section"
import type { ReactNode } from "react"

/**
 * A short row of real listings on the home page. It hides itself when the
 * read fails or returns nothing, so the page never shows invented entries.
 */
export async function FeaturedDirectoryList<T>({
  title,
  description,
  href,
  linkLabel,
  load,
  renderItem,
  itemKey,
  columns = 3,
}: {
  readonly title: string
  readonly description: string
  readonly href: string
  readonly linkLabel: string
  readonly load: () => Promise<readonly T[]>
  readonly renderItem: (item: T) => ReactNode
  readonly itemKey: (item: T) => string
  readonly columns?: 3 | 4
}) {
  const items: readonly T[] = await load().catch(() => [])
  if (items.length === 0) return null

  return (
    <Section spacing="md" aria-labelledby={`featured-${href.slice(1)}`}>
      <Container size="xl" className="space-y-6">
        <div className="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
          <div className="space-y-1">
            <h2
              id={`featured-${href.slice(1)}`}
              className="text-2xl font-medium tracking-tight text-foreground"
            >
              {title}
            </h2>
            <p className="text-sm text-muted-foreground">{description}</p>
          </div>
          <ButtonLink variant="outline" className="rounded-full" href={href}>
            {linkLabel}
          </ButtonLink>
        </div>
        <MotionList
          as="ul"
          className={
            columns === 4
              ? "grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
              : "grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
          }
        >
          {items.map((item) => (
            <MotionItem key={itemKey(item)} as="li" className="h-full">
              {renderItem(item)}
            </MotionItem>
          ))}
        </MotionList>
      </Container>
    </Section>
  )
}
