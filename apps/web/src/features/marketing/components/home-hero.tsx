import { Container } from "@swastholink/ui/components/container"
import { Section } from "@swastholink/ui/components/section"
import { AccountActions } from "@/components/marketing/account-actions"
import { ButtonLink } from "@swastholink/ui/components/button"
import { routes } from "@/config/routes"
import { homeHero, popularSearches } from "../utils/home-copy"

/** The opening screen: promise, popular searches and the two account paths, on a soft brand glow. */
export function HomeHero() {
  return (
    <Section spacing="lg" variant="muted" aria-labelledby="home-title">
      <Container size="xl" className="relative space-y-8">
        <span
          aria-hidden="true"
          className="pointer-events-none absolute -top-16 right-0 hidden size-80 rounded-full bg-primary/10 blur-3xl lg:block"
        />
        <div className="relative max-w-3xl space-y-4">
          <p className="inline-flex items-center gap-2 rounded-full bg-card px-4 py-1.5 text-sm font-medium text-primary shadow-sm shadow-foreground/5">
            <span
              className="size-2 rounded-full bg-primary"
              aria-hidden="true"
            />
            Connected healthcare across Bangladesh
          </p>
          <h1
            id="home-title"
            className="text-4xl font-medium tracking-tight text-foreground sm:text-5xl"
          >
            {homeHero.title}
          </h1>
          <p className="text-lg text-muted-foreground">{homeHero.subtitle}</p>
        </div>
        <div className="relative flex max-w-3xl flex-wrap items-center gap-2">
          <span className="text-sm text-muted-foreground">Popular:</span>
          {popularSearches.map((term) => (
            <ButtonLink
              key={term}
              variant="outline"
              size="sm"
              className="rounded-full"
              href={`${routes.discovery.search}?q=${encodeURIComponent(term)}`}
            >
              {term}
            </ButtonLink>
          ))}
        </div>
        <div className="relative flex flex-wrap gap-3">
          <AccountActions size="lg" registerFirst />
        </div>
      </Container>
    </Section>
  )
}
