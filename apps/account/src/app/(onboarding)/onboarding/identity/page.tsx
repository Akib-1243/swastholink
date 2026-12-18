import type { Metadata } from "next"
import { OnboardingIdentityOverview } from "@/features/onboarding"

export const metadata: Metadata = { title: "Identity" }

export default function OnboardingIdentityPage() {
  return <OnboardingIdentityOverview />
}
