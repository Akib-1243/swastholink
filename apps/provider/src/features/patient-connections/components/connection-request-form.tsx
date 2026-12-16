import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { FormField } from "@/components/shared/form-field"
import { PanelTabs } from "@/components/shared/panel-tabs"
import { SectionCard } from "@/components/shared/section-card"

export function ConnectionRequestForm() {
  return (
    <SectionCard
      title="Request a connection"
      description="The patient decides whether to accept it."
    >
      <PanelTabs
        panels={[
          {
            label: "Send invitation",
            content: (
              <form className="space-y-5">
                <FormField id="connection-email" label="Patient email">
                  <Input id="connection-email" name="email" type="email" />
                </FormField>
                <Button type="submit" disabled>
                  Send invitation
                </Button>
              </form>
            ),
          },
          {
            label: "Find existing patient",
            content: (
              <form className="space-y-5">
                <FormField
                  id="connection-patient-id"
                  label="Patient ID"
                  hint="Use an ID given by the patient or an authorized record source."
                >
                  <Input id="connection-patient-id" name="patientId" />
                </FormField>
                <Button type="submit" disabled>
                  Find patient
                </Button>
              </form>
            ),
          },
        ]}
      />
    </SectionCard>
  )
}
