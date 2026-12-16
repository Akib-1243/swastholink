import { StatGrid } from "@/components/shared/stat-grid"
import { serviceTypes } from "../utils/service-types"

export function IntegrationSummary() {
  return (
    <StatGrid
      stats={[
        {
          label: "Integration types",
          value: serviceTypes.length,
          icon: "grid",
        },
        { label: "Connected services", icon: "plug" },
        { label: "Connection health", icon: "activity" },
      ]}
    />
  )
}
