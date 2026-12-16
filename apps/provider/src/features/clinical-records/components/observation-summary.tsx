import { StatGrid } from "@/components/shared/stat-grid"

export function ObservationSummary() {
  return (
    <StatGrid
      stats={[
        { label: "Blood pressure", note: "mmHg", icon: "gauge" },
        { label: "Heart rate", note: "bpm", icon: "heart" },
        { label: "Body temperature", note: "°C", icon: "thermometer" },
        { label: "Oxygen saturation", note: "%", icon: "activity" },
        { label: "Respiratory rate", note: "breaths/min", icon: "health" },
        { label: "Body weight", note: "kg", icon: "user" },
      ]}
    />
  )
}
