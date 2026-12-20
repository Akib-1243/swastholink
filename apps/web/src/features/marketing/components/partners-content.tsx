import { Container } from "@swastholink/ui/components/container"
import { PageIntro } from "@/components/common/page-intro"
import { routes } from "@/config/routes"
import {
  partnerBenefits,
  partnerSteps,
  partnerTypes,
} from "../utils/partner-copy"
import { CtaBand } from "./cta-band"
import { FeatureGrid } from "./feature-grid"
import { MarketingSection } from "./marketing-section"
import { StepList } from "./step-list"

export const partnerContactHref = `${routes.public.contact}?topic=partner`

export function PartnersContent() {
  return (
    <>
      <Container size="xl" className="pt-8">
        <PageIntro
          title="Partner with SwasthoLink"
          description={
            "Bring your hospital, clinic, diagnostic center or pharmacy onto one connected, consent-first network."
          }
        />
      </Container>
      <MarketingSection id="partner-types" title="Who can partner">
        <FeatureGrid items={partnerTypes} columns={3} />
      </MarketingSection>
      <MarketingSection
        id="partner-benefits"
        title="What you get"
        variant="muted"
      >
        <FeatureGrid items={partnerBenefits} columns={3} />
      </MarketingSection>
      <MarketingSection id="partner-steps" title="How to join">
        <StepList steps={partnerSteps} />
      </MarketingSection>
      <CtaBand
        title="Become a partner"
        description="Tell us about your organization and we will guide you through onboarding."
        primary={{ label: "Contact our team", href: partnerContactHref }}
        secondary={{ label: "How it works", href: routes.public.howItWorks }}
      />
    </>
  )
}
