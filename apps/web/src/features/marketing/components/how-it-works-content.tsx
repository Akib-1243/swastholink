import { Container } from "@swastholink/ui/components/container"
import {
  accountRegisterUrl,
  portalDashboardUrl,
  providerWorkspacesUrl,
} from "@/components/marketing/account-links"
import { PageIntro } from "@/components/common/page-intro"
import { routes } from "@/config/routes"
import { howItWorksTracks } from "../utils/how-it-works-steps"
import { AccountCtaBand } from "./account-cta-band"
import { AudienceStepList } from "./audience-step-list"
import { MarketingSection } from "./marketing-section"

export function HowItWorksContent() {
  return (
    <>
      <Container size="xl" className="pt-8">
        <PageIntro
          title="How SwasthoLink works"
          description={
            "Find a provider, book a visit and share your records with consent. Here are the steps for each kind of user."
          }
        />
      </Container>
      <MarketingSection id="how-tracks" title="Choose who you are">
        <AudienceStepList tracks={howItWorksTracks} />
      </MarketingSection>
      <AccountCtaBand
        visitor={{
          title: "Start with a free account",
          description: "Patients and professionals use the same account.",
          primary: { label: "Create an account", href: accountRegisterUrl },
          secondary: { label: "Read the FAQ", href: routes.public.faq },
        }}
        signedIn={{
          title: "You already have an account",
          description:
            "Patients continue in the portal; professionals continue in their provider workspace.",
          primary: { label: "Open my portal", href: portalDashboardUrl },
          secondary: {
            label: "Open provider workspace",
            href: providerWorkspacesUrl,
          },
        }}
      />
    </>
  )
}
