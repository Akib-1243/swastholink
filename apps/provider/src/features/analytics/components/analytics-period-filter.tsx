import { FilterSelect } from "@/components/shared/filter-select"

export function AnalyticsPeriodFilter() {
  return (
    <FilterSelect
      label="Period"
      name="period"
      options={[
        "Last 30 days",
        "Last 7 days",
        "Last 90 days",
        "Last 12 months",
      ]}
    />
  )
}
