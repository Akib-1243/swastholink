import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SupplySuppliersView } from "@/features/supply"

export const metadata: Metadata = { title: "Suppliers" }

export default function SupplySuppliersPage() {
  return (
    <>
      <PageHeader
        title={"Suppliers"}
        description={"Approved suppliers and contacts."}
      />
      <SupplySuppliersView />
    </>
  )
}
