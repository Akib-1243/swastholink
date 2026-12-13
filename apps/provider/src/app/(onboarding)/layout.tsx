import type { ReactNode } from "react"
import { ProviderEntryShell } from "@/components/layout/provider-entry-shell"

export default function Layout({ children }: { children: ReactNode }) {
  return <ProviderEntryShell>{children}</ProviderEntryShell>
}
