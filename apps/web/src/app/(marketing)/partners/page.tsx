import type { Metadata } from "next"
import { PartnersContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = pageMetadata({
  title: "Partners",
  description: "Bring your hospital, clinic, lab or pharmacy onto SwasthoLink.",
  path: "/partners",
})

export default function PartnersPage() {
  return <PartnersContent />
}
