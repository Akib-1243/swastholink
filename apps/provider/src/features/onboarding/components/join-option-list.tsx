import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export function JoinOptionList() {
  return (
    <SectionLinks
      label="Ways to join"
      links={[
        {
          label: "Healthcare professional",
          description:
            "Join as a doctor or other professional and manage your own practice.",
          icon: "stethoscope",
          href: routes.onboarding.professional,
        },
        {
          label: "Healthcare organization",
          description: "Set up a clinic, hospital or diagnostic center.",
          icon: "hospital",
          href: routes.onboarding.organization,
        },
      ]}
    />
  )
}
