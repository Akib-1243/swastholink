import type { ReactNode } from "react"
import { ProviderEntryShell } from "@/components/layout/provider-entry-shell"
import { requireAuth } from "@/lib/auth/require-auth"

export const dynamic = "force-dynamic"

export default async function Layout({ children }: { children: ReactNode }) {
  await requireAuth("/join")
  return <ProviderEntryShell>{children}</ProviderEntryShell>
}
