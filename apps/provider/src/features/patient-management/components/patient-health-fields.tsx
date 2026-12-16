import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { FormField } from "@/components/shared/form-field"
import type { PatientRegistrationStepProps } from "../types/patient-registration"

const bloodGroups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"]

export function PatientHealthFields({
  values,
  onChange,
}: PatientRegistrationStepProps) {
  return (
    <>
      <FormField id="patient-blood-group" label="Blood group (optional)">
        <NativeSelect
          id="patient-blood-group"
          value={values.bloodGroup}
          onChange={(event) => onChange({ bloodGroup: event.target.value })}
        >
          <NativeSelectOption value="">Not provided</NativeSelectOption>
          {bloodGroups.map((group) => (
            <NativeSelectOption key={group}>{group}</NativeSelectOption>
          ))}
        </NativeSelect>
      </FormField>
      <FormField id="patient-allergies" label="Known allergies (optional)">
        <Input
          id="patient-allergies"
          value={values.allergies}
          onChange={(event) => onChange({ allergies: event.target.value })}
        />
      </FormField>
    </>
  )
}
