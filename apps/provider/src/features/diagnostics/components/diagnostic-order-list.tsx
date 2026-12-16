import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function DiagnosticOrderList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total orders", icon: "test-tube" },
          { label: "Pending", icon: "clock" },
          { label: "In progress", icon: "activity" },
          { label: "Completed", icon: "check" },
        ]}
      />
      <RecordList
        title="Order queue"
        description="Diagnostic requests and their progress"
        search="Search orders"
        filters={[
          {
            label: "Category",
            name: "category",
            options: ["All orders", "Laboratory", "Imaging", "Other"],
          },
        ]}
        columns={["Order", "Patient", "Category", "Status"]}
        empty={{
          icon: "test-tube",
          title: "No orders to show",
          description: "Diagnostic orders will be listed here.",
        }}
      />
    </div>
  )
}
