import { Container } from "@swastholink/ui/components/container"
import { PageIntro } from "@/components/common/page-intro"
import { routes } from "@/config/routes"
import {
  aboutApps,
  aboutMission,
  aboutPrinciples,
  aboutWhat,
} from "../utils/about-copy"
import { AudienceCards } from "./audience-cards"
import { CtaBand } from "./cta-band"
import { FeatureGrid } from "./feature-grid"
import { MarketingSection } from "./marketing-section"

export function AboutContent() {
  return (
    <>
      <Container size="xl" className="pt-8">
        <PageIntro title="About SwasthoLink" description={aboutMission.text} />
      </Container>
      <MarketingSection id="about-what" title={aboutWhat.title}>
        <div className="max-w-prose space-y-4 text-base text-foreground">
          {aboutWhat.paragraphs.map((text) => (
            <p key={text}>{text}</p>
          ))}
        </div>
      </MarketingSection>
      <MarketingSection
        id="about-principles"
        title="What we stand for"
        variant="muted"
      >
        <FeatureGrid items={aboutPrinciples} />
      </MarketingSection>
      <MarketingSection
        id="about-apps"
        title="How the apps fit together"
        description="One account opens each part of SwasthoLink."
      >
        <AudienceCards items={aboutApps} />
      </MarketingSection>
      <CtaBand
        title="Want to work with us?"
        description="Hospitals, clinics, labs and pharmacies can join the network."
        primary={{ label: "Become a partner", href: routes.public.partners }}
        secondary={{ label: "Contact us", href: routes.public.contact }}
      />
    </>
  )
}
