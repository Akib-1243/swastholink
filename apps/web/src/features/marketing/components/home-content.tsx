import { ButtonLink } from "@swastholink/ui/components/button"
import { JsonLd } from "@/components/seo/json-ld"
import { routes } from "@/config/routes"
import { FeaturedOrganizationList } from "@/features/organizations"
import { FeaturedPackageList } from "@/features/packages"
import { FeaturedProfessionalList } from "@/features/professionals"
import { FeaturedSpecialtyList } from "@/features/specialties"
import { FeaturedTestList } from "@/features/tests"
import { websiteData } from "@/lib/seo/structured-data"
import {
  careFeatures,
  homeSteps,
  privacyPromises,
  providerGateways,
} from "../utils/home-copy"
import { AudienceCards } from "./audience-cards"
import { FeatureGrid } from "./feature-grid"
import { HomeHero } from "./home-hero"
import { LatestArticles } from "./latest-articles"
import { MarketingSection } from "./marketing-section"
import { StepList } from "./step-list"

/**
 * Home page, top to bottom, in the order of the approved page plan. The
 * directory and news rows read published data and each hides itself when
 * empty or on failure.
 */
export function HomeContent() {
  return (
    <>
      <JsonLd data={websiteData()} />
      <HomeHero />
      <MarketingSection
        id="home-care"
        title="Everything for your care, in one place"
      >
        <FeatureGrid items={careFeatures} />
      </MarketingSection>
      <FeaturedSpecialtyList
        title="Find care by speciality"
        description="Not sure who to see? Start with what's bothering you."
      />
      <FeaturedProfessionalList
        title="See a doctor soon"
        description="Verified doctors with the earliest free appointment first."
        sort="soonest"
      />
      <FeaturedTestList />
      <FeaturedPackageList />
      <FeaturedOrganizationList
        title="Hospitals and clinics"
        description="Verified hospitals, clinics and diagnostic centres, with opening hours and directions."
      />
      <MarketingSection id="home-steps" title="How it works" variant="muted">
        <StepList steps={homeSteps} />
        <ButtonLink variant="outline" href={routes.public.howItWorks}>
          Learn more
        </ButtonLink>
      </MarketingSection>
      <MarketingSection
        id="home-privacy"
        title="Your records, your rules"
        description="Health information is personal. SwasthoLink is built so you stay in control of it."
      >
        <FeatureGrid items={privacyPromises} columns={3} />
      </MarketingSection>
      <MarketingSection
        id="home-providers"
        title="Work in healthcare?"
        variant="muted"
      >
        <AudienceCards items={providerGateways} columns={2} />
      </MarketingSection>
      <LatestArticles />
    </>
  )
}
