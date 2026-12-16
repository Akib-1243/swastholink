import type { Metadata } from "next"
import { OnboardingComplete } from "@/features/onboarding"

export const metadata: Metadata = { title: "Onboarding complete" }

export default function OnboardingCompletePage() {
  return <OnboardingComplete />
}
