import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { FormField } from "@/components/shared/form-field"
import type { PatientRegistrationStepProps } from "../types/patient-registration"

export function PatientIdentityFields({
  values,
  onChange,
}: PatientRegistrationStepProps) {
  return (
    <>
      <FormField id="patient-first-name" label="First name">
        <Input
          id="patient-first-name"
          value={values.firstName}
          onChange={(event) => onChange({ firstName: event.target.value })}
        />
      </FormField>
      <FormField id="patient-last-name" label="Last name">
        <Input
          id="patient-last-name"
          value={values.lastName}
          onChange={(event) => onChange({ lastName: event.target.value })}
        />
      </FormField>
      <FormField id="patient-birth-date" label="Date of birth">
        <Input
          id="patient-birth-date"
          type="date"
          value={values.birthDate}
          onChange={(event) => onChange({ birthDate: event.target.value })}
        />
      </FormField>
      <FormField id="patient-gender" label="Gender">
        <NativeSelect
          id="patient-gender"
          value={values.gender}
          onChange={(event) => onChange({ gender: event.target.value })}
        >
          <NativeSelectOption value="">Select</NativeSelectOption>
          <NativeSelectOption>Female</NativeSelectOption>
          <NativeSelectOption>Male</NativeSelectOption>
          <NativeSelectOption>Other</NativeSelectOption>
          <NativeSelectOption>Prefer not to say</NativeSelectOption>
        </NativeSelect>
      </FormField>
    </>
  )
}
