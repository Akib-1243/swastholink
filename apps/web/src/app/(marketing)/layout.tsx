import type { ReactNode } from "react"
import { PublicSiteLayout } from "@/components/layout/site-layout"

export default function Layout({ children }: { children: ReactNode }) {
  return <PublicSiteLayout>{children}</PublicSiteLayout>
}
