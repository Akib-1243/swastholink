import { Container } from "@swastholink/ui/components/container"
import { Section } from "@swastholink/ui/components/section"
import { AccountActions } from "@/components/marketing/account-actions"
import { SearchForm } from "@/features/search"
import { homeHero } from "../utils/home-copy"

export function HomeHero() {
  return (
    <Section spacing="lg" variant="muted" aria-labelledby="home-title">
      <Container size="xl" className="space-y-8">
        <div className="max-w-3xl space-y-4">
          <h1
            id="home-title"
            className="text-4xl font-medium tracking-tight text-foreground sm:text-5xl"
          >
            {homeHero.title}
          </h1>
          <p className="text-lg text-muted-foreground">{homeHero.subtitle}</p>
        </div>
        <div className="max-w-3xl">
          <SearchForm size="large" />
        </div>
        <div className="flex flex-wrap gap-3">
          <AccountActions size="lg" registerFirst />
        </div>
      </Container>
    </Section>
  )
}
