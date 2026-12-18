import type { Metadata } from "next"
import { AboutContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "About",
  description: "What SwasthoLink is, and the principles it is built on.",
  path: "/about",
})

export default function AboutPage() {
  return <AboutContent />
}
