import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function MemberList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total members", icon: "users" },
          { label: "Active staff", icon: "check" },
          { label: "Assigned roles", icon: "shield-check" },
        ]}
      />
      <RecordList
        title="Member directory"
        description="People in this organization"
        search="Search members"
        filters={[
          {
            label: "Role",
            name: "role",
            options: ["All roles", "Administrator", "Provider", "Staff"],
          },
        ]}
        columns={["Member", "Email", "Role", "Status"]}
        empty={{
          icon: "users",
          title: "No members to show",
          description: "Members of this organization will be listed here.",
        }}
      />
    </div>
  )
}
