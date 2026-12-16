import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function CredentialList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Documents added", icon: "file-text" },
          { label: "Verified credentials", icon: "shield-check" },
          { label: "Expiring soon", icon: "clock" },
        ]}
      />
      <RecordList
        title="Credential library"
        description="Licenses, certificates and supporting documents"
        search="Search credentials"
        filters={[
          {
            label: "Category",
            name: "category",
            options: [
              "All categories",
              "Professional licenses",
              "Certifications",
              "Accreditations",
              "Supporting documents",
            ],
          },
        ]}
        columns={["Document", "Category", "Expires", "Verification"]}
        empty={{
          icon: "award",
          title: "No credentials to show",
          description: "Credentials will be listed here.",
        }}
      />
    </div>
  )
}
