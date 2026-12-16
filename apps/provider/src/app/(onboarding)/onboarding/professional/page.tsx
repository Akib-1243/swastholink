import { redirect } from "next/navigation"
import { siteConfig } from "@/config/site"

/** Enrollment belongs to the account app. */
export default function OnboardingProfessionalPage() {
  redirect(`${siteConfig.accountUrl}/onboarding/professional`)
}
