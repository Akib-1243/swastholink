import type { Patient } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { formatBirthDate } from "../utils/format-birth-date"

const genders = {
  female: "Female",
  male: "Male",
  other: "Other",
  unknown: "Unknown",
} as const satisfies Record<
  NonNullable<Patient["administrativeGender"]>,
  string
>

export function PatientProfileDetails({
  patient,
}: {
  readonly patient: Patient
}) {
  const { displayName, birthDate, administrativeGender } = patient
  const details = [
    { label: "Name", value: displayName },
    {
      label: "Date of birth",
      value: birthDate ? formatBirthDate(birthDate) : "Not provided",
    },
    {
      label: "Gender",
      value: administrativeGender
        ? genders[administrativeGender]
        : "Not provided",
    },
  ]

  return (
    <Card>
      <CardHeader>
        <CardTitle>Personal details</CardTitle>
        <CardDescription>
          This is your patient name. It can differ from the name on your
          SwasthoLink account.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <dl className="grid gap-x-6 gap-y-4 sm:grid-cols-2">
          {details.map(({ label, value }) => (
            <div key={label} className="min-w-0 space-y-1">
              <dt className="text-sm text-muted-foreground">{label}</dt>
              <dd className="font-medium break-words">{value}</dd>
            </div>
          ))}
        </dl>
      </CardContent>
    </Card>
  )
}
