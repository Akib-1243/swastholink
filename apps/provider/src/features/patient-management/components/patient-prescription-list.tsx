import { RecordList } from "@/components/shared/record-list"

export function PatientPrescriptionList() {
  return (
    <RecordList
      title="Prescription records"
      description="Medication and dosage history"
      filters={[
        {
          label: "Prescription status",
          name: "status",
          options: ["All prescriptions", "Active", "Completed", "Discontinued"],
        },
      ]}
      columns={["Medication", "Dosage", "Prescribed date", "Status"]}
      empty={{
        icon: "pill",
        title: "No prescriptions to show",
        description: "Prescriptions for this patient will be listed here.",
      }}
    />
  )
}
