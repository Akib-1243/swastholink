import type { Metadata } from "next"
import { HomeContent } from "@/features/marketing"
import { pageMetadata } from "@/lib/seo/metadata"

export const metadata: Metadata = {
  ...pageMetadata({
    title: "Find verified healthcare",
    description:
      "Find verified professionals and healthcare organizations, and keep your health records under your consent.",
    path: "/",
  }),
  title: { absolute: "SwasthoLink | Find verified healthcare" },
}

export default function HomePage() {
  return <HomeContent />
}
