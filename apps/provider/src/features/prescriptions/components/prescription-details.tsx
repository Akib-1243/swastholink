import { EmptyState } from "@swastholink/ui/components/empty-state"
import { DetailList } from "@/components/shared/detail-list"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { RecordTable } from "@/components/shared/record-table"
import { SectionCard } from "@/components/shared/section-card"

export function PrescriptionDetails({
  prescriptionId,
}: {
  readonly prescriptionId: string
}) {
  return (
    <div className="space-y-6">
      <SectionCard title="Prescription">
        <DetailList
          items={[
            { label: "Prescription ID", value: prescriptionId },
            { label: "Patient" },
            { label: "Prescription date" },
            { label: "Prescriber" },
            { label: "Pharmacy" },
            { label: "Status" },
          ]}
        />
      </SectionCard>
      <SectionCard title="Contents">
        <PanelTabs
          panels={[
            {
              label: "Medications",
              content: (
                <RecordTable
                  label="Prescribed medications"
                  columns={["Medication", "Dosage", "Frequency", "Duration"]}
                  empty={
                    <EmptyState
                      icon="pill"
                      title="No medications to show"
                      description="Medications on this prescription will be listed here."
                    />
                  }
                />
              ),
            },
            {
              label: "Instructions",
              content: (
                <EmptyState
                  icon="file-text"
                  title="No instructions to show"
                  description="Instructions for the patient will be shown here."
                />
              ),
            },
            {
              label: "Change history",
              content: (
                <EmptyState
                  icon="history"
                  title="No changes to show"
                  description="Updates to this prescription will be listed here."
                />
              ),
            },
          ]}
        />
      </SectionCard>
    </div>
  )
}
