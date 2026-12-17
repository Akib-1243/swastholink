"use client"

import type { DataSubjectRequestType } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Label } from "@swastholink/ui/components/label"
import { NativeSelect } from "@swastholink/ui/components/native-select"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useState } from "react"
import { useCreateDataSubjectRequest } from "../hooks/use-create-data-subject-request"

const TYPES: readonly { value: DataSubjectRequestType; label: string }[] = [
  { value: "access", label: "Access my data" },
  { value: "correction", label: "Correct my data" },
  { value: "deletion", label: "Delete my data" },
  { value: "restriction", label: "Restrict use of my data" },
  { value: "portability", label: "Take my data elsewhere" },
]

/** Raises one request about the signed-in account's own data. */
export function DataSubjectRequestForm() {
  const create = useCreateDataSubjectRequest()
  const [requestType, setRequestType] =
    useState<DataSubjectRequestType>("access")
  const [note, setNote] = useState("")
  const [message, setMessage] = useState<string | null>(null)

  async function submit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault()
    setMessage(null)

    try {
      await create.mutateAsync({
        requestType,
        note: note.trim() === "" ? null : note.trim(),
      })
      setNote("")
      setMessage("Your request was sent.")
    } catch {
      setMessage("Your request could not be sent. Try again.")
    }
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle className="text-base">Ask about your data</CardTitle>
        <CardDescription>
          We will answer in the account app. Nothing is deleted until the
          request is reviewed.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <form className="space-y-4" onSubmit={(event) => void submit(event)}>
          <div className="space-y-2">
            <Label htmlFor="request-type">What do you want?</Label>
            <NativeSelect
              id="request-type"
              value={requestType}
              onChange={(event) =>
                setRequestType(event.target.value as DataSubjectRequestType)
              }
            >
              {TYPES.map((type) => (
                <option key={type.value} value={type.value}>
                  {type.label}
                </option>
              ))}
            </NativeSelect>
          </div>

          <div className="space-y-2">
            <Label htmlFor="request-note">Anything we should know?</Label>
            <Textarea
              id="request-note"
              value={note}
              maxLength={1000}
              placeholder="Optional"
              onChange={(event) => setNote(event.target.value)}
            />
          </div>

          <Button type="submit" disabled={create.isPending}>
            {create.isPending ? "Sending…" : "Send request"}
          </Button>

          {message ? (
            <p className="text-sm text-muted-foreground" role="status">
              {message}
            </p>
          ) : null}
        </form>
      </CardContent>
    </Card>
  )
}
