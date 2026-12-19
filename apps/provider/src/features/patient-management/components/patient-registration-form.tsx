"use client"

import { Button, buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Progress } from "@swastholink/ui/components/progress"
import Link from "next/link"
import { useState } from "react"
import { routes } from "@/config/routes"
import type { PatientRegistrationValues } from "../types/patient-registration"
import { PatientContactFields } from "./patient-contact-fields"
import { PatientHealthFields } from "./patient-health-fields"
import { PatientIdentityFields } from "./patient-identity-fields"

const steps = [
  { title: "Personal information", Fields: PatientIdentityFields },
  { title: "Contact information", Fields: PatientContactFields },
  { title: "Health information", Fields: PatientHealthFields },
] as const

const emptyValues: PatientRegistrationValues = {
  firstName: "",
  lastName: "",
  birthDate: "",
  gender: "",
  phone: "",
  email: "",
  address: "",
  emergencyContact: "",
  bloodGroup: "",
  allergies: "",
}

export function PatientRegistrationForm({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const [index, setIndex] = useState(0)
  const [values, setValues] = useState(emptyValues)
  const { title, Fields } = steps[index] ?? steps[0]
  const isLast = index === steps.length - 1

  return (
    <Card className="rounded-3xl">
      <CardHeader>
        <CardTitle>
          <h2>{title}</h2>
        </CardTitle>
        <CardDescription>
          Step {index + 1} of {steps.length}
        </CardDescription>
      </CardHeader>
      <CardContent className="gap-6">
        <Progress
          aria-label="Registration progress"
          value={((index + 1) / steps.length) * 100}
        />
        <div className="grid gap-5 sm:grid-cols-2">
          <Fields
            values={values}
            onChange={(changes) =>
              setValues((current) => ({ ...current, ...changes }))
            }
          />
        </div>
      </CardContent>
      <CardFooter className="flex-wrap justify-between gap-2 border-t">
        <Link
          href={routes.workspaceScoped.patients.directory(workspaceId)}
          className={buttonVariants({ variant: "ghost" })}
        >
          Cancel
        </Link>
        <div className="flex gap-2">
          {index > 0 ? (
            <Button variant="outline" onClick={() => setIndex(index - 1)}>
              Back
            </Button>
          ) : null}
          {isLast ? (
            <Button disabled>Register patient</Button>
          ) : (
            <Button onClick={() => setIndex(index + 1)}>Continue</Button>
          )}
        </div>
      </CardFooter>
    </Card>
  )
}
