import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PackagesView } from "@/features/service-operations"

export const metadata: Metadata = { title: "Packages" }

export default function PackagesPage() {
  return (
    <>
      <PageHeader
        title="Packages"
        description="Health checkups that bundle tests and services at one price."
      />
      <PackagesView />
    </>
  )
}
