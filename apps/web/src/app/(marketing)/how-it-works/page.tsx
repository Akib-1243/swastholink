import type { Metadata } from "next"
import { HowItWorksContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "How it works",
  description: "The steps for patients, professionals and organizations.",
  path: "/how-it-works",
})

export default function HowItWorksPage() {
  return <HowItWorksContent />
}
