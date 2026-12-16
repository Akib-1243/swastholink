import { RecordList } from "@/components/shared/record-list"

export function ObservationList() {
  return (
    <RecordList
      title="Observation history"
      description="Recorded values and measurement dates"
      filters={[
        {
          label: "Period",
          name: "period",
          options: [
            "All time",
            "Last 7 days",
            "Last 30 days",
            "Last 12 months",
          ],
        },
      ]}
      columns={["Observation", "Value", "Recorded at", "Source"]}
      empty={{
        icon: "activity",
        title: "No observations to show",
        description: "Vital signs and measurements will be listed here.",
      }}
    />
  )
}
