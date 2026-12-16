import type { Metadata } from "next"
import { OrganizationEnrollmentForm } from "@/features/onboarding"

export const metadata: Metadata = { title: "Organization enrollment" }

export default function OnboardingOrganizationPage() {
  return <OrganizationEnrollmentForm />
}
