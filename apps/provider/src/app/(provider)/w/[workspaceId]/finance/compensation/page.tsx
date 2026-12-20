import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { FinanceCompensationView } from "@/features/finance"

export const metadata: Metadata = { title: "Compensation" }

export default function FinanceCompensationPage() {
  return (
    <>
      <PageHeader
        title={"Compensation"}
        description={"Staff and professional compensation."}
      />
      <FinanceCompensationView />
    </>
  )
}
