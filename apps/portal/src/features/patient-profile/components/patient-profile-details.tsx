import type { Patient } from "@swastholink/contracts"
import {
  Card,
  CardAction,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { ReactNode } from "react"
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
  action,
}: {
  readonly patient: Patient
  readonly action?: ReactNode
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
    <Card className="border-border/70 bg-card/90 shadow-sm">
      <CardHeader>
        <CardTitle>Personal details</CardTitle>
        <CardDescription>
          This is your patient name. It can differ from the name on your
          SwasthoLink account.
        </CardDescription>
        {action && <CardAction>{action}</CardAction>}
      </CardHeader>
      <CardContent>
        <dl className="grid gap-3 sm:grid-cols-2">
          {details.map(({ label, value }, index) => (
            <div
              key={label}
              className={`min-w-0 space-y-1 rounded-xl border border-border/70 bg-background/80 p-4 ${
                index === 0 ? "sm:col-span-2" : ""
              }`}
            >
              <dt className="text-sm text-muted-foreground">{label}</dt>
              <dd className="break-words text-base font-semibold">{value}</dd>
            </div>
          ))}
        </dl>
      </CardContent>
    </Card>
  )
}
