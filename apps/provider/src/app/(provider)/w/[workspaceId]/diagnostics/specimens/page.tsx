import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { DiagnosticsSpecimensView } from "@/features/diagnostics"

export const metadata: Metadata = { title: "Specimens" }

export default function DiagnosticsSpecimensPage() {
  return (
    <>
      <PageHeader title={"Specimens"} description={"Specimens collected and their chain of custody."} />
      <DiagnosticsSpecimensView />
    </>
  )
}
