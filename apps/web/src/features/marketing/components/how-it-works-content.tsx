import { Container } from "@swastholink/ui/components/container"
import { accountRegisterUrl } from "@/components/marketing/account-cta"
import { routes } from "@/config/routes"
import { howItWorksTracks } from "../utils/how-it-works-steps"
import { AudienceStepList } from "./audience-step-list"
import { CtaBand } from "./cta-band"
import { MarketingSection } from "./marketing-section"

export function HowItWorksContent() {
  return (
    <>
      <Container size="xl" className="pt-8">
      </Container>
      <MarketingSection id="how-tracks" title="Choose who you are">
        <AudienceStepList tracks={howItWorksTracks} />
      </MarketingSection>
      <CtaBand
        title="Start with a free account"
        description="Patients and professionals use the same account."
        primary={{ label: "Create an account", href: accountRegisterUrl }}
        secondary={{ label: "Read the FAQ", href: routes.public.faq }}
      />
    </>
  )
}
