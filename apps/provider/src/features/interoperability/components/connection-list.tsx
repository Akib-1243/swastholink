import { RecordList } from "@/components/shared/record-list"

export function ConnectionList() {
  return (
    <RecordList
      title="Connections"
      description="Systems connected to this workspace"
      columns={["System", "Category", "Last exchange", "Status"]}
      empty={{
        icon: "plug",
        title: "No connections to show",
        description: "Connected systems will be listed here.",
      }}
    />
  )
}
