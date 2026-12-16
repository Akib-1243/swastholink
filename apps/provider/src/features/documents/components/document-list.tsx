import { RecordList } from "@/components/shared/record-list"
import { StatGrid } from "@/components/shared/stat-grid"

export function DocumentList() {
  return (
    <div className="space-y-6">
      <StatGrid
        stats={[
          { label: "Total documents", icon: "file-text" },
          { label: "Storage used", icon: "folder" },
        ]}
      />
      <RecordList
        title="Document library"
        description="Clinical files, reports, forms and practice documents"
        search="Search documents"
        filters={[
          {
            label: "Folder",
            name: "folder",
            options: [
              "All documents",
              "Clinical records",
              "Prescriptions",
              "Lab reports",
              "Consent forms",
              "Administrative",
            ],
          },
        ]}
        columns={["Document", "Folder", "Added", "Added by"]}
        empty={{
          icon: "folder",
          title: "No documents to show",
          description: "Documents of this workspace will be listed here.",
        }}
      />
    </div>
  )
}
