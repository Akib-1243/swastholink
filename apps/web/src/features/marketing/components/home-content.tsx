import { accountRegisterUrl, portalDashboardUrl } from "@/components/marketing/account-links"
import { JsonLd } from "@/components/seo/json-ld"
import { routes } from "@/config/routes"
import { FeaturedOrganizationList } from "@/features/organizations"
import { FeaturedProfessionalList } from "@/features/professionals"
import { FeaturedSpecialtyList } from "@/features/specialties"
import { websiteData } from "@/lib/seo/structured-data"
import { homeFaqEntries } from "../utils/faq-entries"
import { audienceGateways, directoryCategories, interoperability, patientCapabilities, trustPrinciples } from "../utils/home-copy"
import { AccountCtaBand } from "./account-cta-band"
import { AudienceCards } from "./audience-cards"
import { CategoryGrid } from "./category-grid"
import { FaqAccordion } from "./faq-accordion"
import { FeatureGrid } from "./feature-grid"
import { HomeHero } from "./home-hero"
import { MarketingSection } from "./marketing-section"

/**
 * Home page, top to bottom. The three featured rows read the public
 * directory and hide themselves on failure; no counts or ratings are shown.
 */
export function HomeContent() {
  return (
    <>
      <JsonLd data={websiteData()} />
      <HomeHero />
      <MarketingSection id="home-trust" title="Built on trust" description="Four promises every part of SwasthoLink keeps.">
        <FeatureGrid items={trustPrinciples} />
      </MarketingSection>
      <MarketingSection id="home-categories" title="Browse the directory" variant="muted">
        <CategoryGrid items={directoryCategories} />
      </MarketingSection>
      <FeaturedSpecialtyList />
      <FeaturedProfessionalList />
      <FeaturedOrganizationList />
      <MarketingSection
        id="home-capabilities"
        title="Your health, in one place"
        description="After you sign in, the patient portal brings your care together."
        variant="muted"
      >
        <FeatureGrid items={patientCapabilities} />
      </MarketingSection>
      <MarketingSection id="home-audiences" title="Where to start">
        <AudienceCards items={audienceGateways} />
      </MarketingSection>
      <MarketingSection id="home-interoperability" title={interoperability.title} description={interoperability.description} variant="muted" />
      <MarketingSection id="home-faq" title="Common questions">
        <div className="max-w-3xl space-y-4">
          <FaqAccordion entries={homeFaqEntries} />
          <a className="inline-block text-sm text-primary underline-offset-4 hover:underline" href={routes.public.faq}>
            See all questions
          </a>
        </div>
      </MarketingSection>
      <AccountCtaBand
        visitor={{
          title: "Ready when you are",
          description: "Create a free account to book care and keep your records in one place.",
          primary: { label: "Create an account", href: accountRegisterUrl },
          secondary: { label: "Find care", href: routes.discovery.search },
        }}
        signedIn={{
          title: "Welcome back",
          description: "Your records, bookings and consent are in your patient portal.",
          primary: { label: "Open my portal", href: portalDashboardUrl },
          secondary: { label: "Find care", href: routes.discovery.search },
        }}
      />
    </>
  )
}
