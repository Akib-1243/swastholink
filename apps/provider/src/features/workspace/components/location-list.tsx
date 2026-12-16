import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function LocationList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total locations", icon: "map" },
          { label: "Active branches", icon: "check" },
          { label: "Areas covered", icon: "map-pin" },
        ]}
      />
      <RecordList
        title="Location directory"
        description="Branches and their addresses"
        search="Search locations"
        columns={["Location", "Address", "Contact", "Status"]}
        empty={{
          icon: "map-pin",
          title: "No locations to show",
          description: "Locations of this organization will be listed here.",
        }}
      />
    </div>
  )
}
