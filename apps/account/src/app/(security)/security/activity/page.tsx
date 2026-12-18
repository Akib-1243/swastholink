import type { Metadata } from "next"
import { SecurityActivitySettings } from "@/features/sessions"

export const metadata: Metadata = { title: "Security activity" }

export default function SecurityActivityPage() {
  return <SecurityActivitySettings />
}
