import { Input } from "@swastholink/ui/components/input"
import { FormField } from "@/components/shared/form-field"
import type { PatientRegistrationStepProps } from "../types/patient-registration"

export function PatientContactFields({
  values,
  onChange,
}: PatientRegistrationStepProps) {
  return (
    <>
      <FormField id="patient-phone" label="Phone number">
        <Input
          id="patient-phone"
          type="tel"
          placeholder="+880"
          value={values.phone}
          onChange={(event) => onChange({ phone: event.target.value })}
        />
      </FormField>
      <FormField id="patient-email" label="Email address">
        <Input
          id="patient-email"
          type="email"
          value={values.email}
          onChange={(event) => onChange({ email: event.target.value })}
        />
      </FormField>
      <FormField id="patient-address" label="Address" className="sm:col-span-2">
        <Input
          id="patient-address"
          value={values.address}
          onChange={(event) => onChange({ address: event.target.value })}
        />
      </FormField>
      <FormField
        id="patient-emergency-contact"
        label="Emergency contact"
        hint="Name and phone number."
        className="sm:col-span-2"
      >
        <Input
          id="patient-emergency-contact"
          value={values.emergencyContact}
          onChange={(event) =>
            onChange({ emergencyContact: event.target.value })
          }
        />
      </FormField>
    </>
  )
}
