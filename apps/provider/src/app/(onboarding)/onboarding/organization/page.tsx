import { redirect } from "next/navigation"
import { siteConfig } from "@/config/site"

/** Enrollment belongs to the account app. */
export default function OnboardingOrganizationPage() {
  redirect(`${siteConfig.accountUrl}/onboarding/organization`)
}
