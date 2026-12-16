"use client"

import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useState } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { noteTypes } from "../utils/note-types"

const emptyNote = { title: "", type: "consultation", body: "" }

export function ClinicalNoteForm() {
  const [note, setNote] = useState(emptyNote)
  const update = (changes: Partial<typeof emptyNote>) =>
    setNote((current) => ({ ...current, ...changes }))

  return (
    <SectionCard title="New note">
      <div className="grid gap-5 sm:grid-cols-2">
        <FormField id="note-title" label="Note title">
          <Input
            id="note-title"
            value={note.title}
            onChange={(event) => update({ title: event.target.value })}
          />
        </FormField>
        <FormField id="note-type" label="Document type">
          <NativeSelect
            id="note-type"
            value={note.type}
            onChange={(event) => update({ type: event.target.value })}
          >
            {noteTypes.map(({ value, label }) => (
              <NativeSelectOption key={value} value={value}>
                {label}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>
        <FormField
          id="note-body"
          label="Note"
          hint={`${note.body.length} characters`}
          className="sm:col-span-2"
        >
          <Textarea
            id="note-body"
            className="min-h-72"
            value={note.body}
            onChange={(event) => update({ body: event.target.value })}
            placeholder={
              note.type === "soap"
                ? "Subjective:\n\nObjective:\n\nAssessment:\n\nPlan:"
                : undefined
            }
          />
        </FormField>
      </div>
      <div className="flex gap-2">
        <Button disabled>Save note</Button>
        <Button variant="outline" onClick={() => setNote(emptyNote)}>
          Clear
        </Button>
      </div>
    </SectionCard>
  )
}
