import type { Metadata } from "next"
import { AccountOverview } from "@/features/identity"

export const metadata: Metadata = { title: "Account overview" }

export default function OverviewPage() {
  return <AccountOverview />
}
