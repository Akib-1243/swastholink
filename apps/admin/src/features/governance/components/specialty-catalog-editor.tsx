"use client"

import type { CatalogEntry } from "@swastholink/contracts"
import { ApiError } from "@swastholink/api-client"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@swastholink/ui/components/table"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { PasswordConfirmForm } from "@/components/shared"
import { confirmAdminPassword } from "../hooks/use-confirm-password"
import { useSaveSpecialty } from "../hooks/use-save-specialty"
import { saveSpecialtySchema } from "../schemas/save-specialty"

function message(error: unknown) {
  if (error instanceof ApiError && error.fieldErrors) {
    const fields = Object.values(error.fieldErrors).flat().join(" ")
    if (fields) return fields
  }
  return error instanceof Error
    ? error.message
    : "The specialty could not be saved."
}

export function SpecialtyCatalogEditor({
  initialEntries,
}: {
  readonly initialEntries: readonly CatalogEntry[]
}) {
  const key = initialEntries
    .map((entry) => `${entry.id}:${entry.version}`)
    .join("|")
  return (
    <SpecialtyCatalogEditorForm key={key} initialEntries={initialEntries} />
  )
}

function SpecialtyCatalogEditorForm({
  initialEntries,
}: {
  readonly initialEntries: readonly CatalogEntry[]
}) {
  const router = useRouter()
  const save = useSaveSpecialty()
  const [entries, setEntries] = useState([...initialEntries])
  const [editing, setEditing] = useState<CatalogEntry | null>(null)
  const [needsPassword, setNeedsPassword] = useState(false)
  const [confirming, setConfirming] = useState(false)
  const [validationError, setValidationError] = useState("")

  function submit(
    event: FormEvent<HTMLFormElement>,
    operation: "create" | "update"
  ) {
    event.preventDefault()
    const form = event.currentTarget
    const values = new FormData(form)
    const parsed = saveSpecialtySchema.safeParse({
      code: values.get("code"),
      name: values.get("name"),
      slug: values.get("slug") ?? "",
      status: values.get("status") ?? "active",
    })
    if (!parsed.success) {
      setValidationError(
        parsed.error.issues[0]?.message ?? "Check the specialty fields."
      )
      return
    }
    setValidationError("")

    const input =
      operation === "create"
        ? {
            operation,
            code: parsed.data.code,
            name: parsed.data.name,
            slug: parsed.data.slug || undefined,
          }
        : editing
          ? {
              operation,
              id: editing.id,
              version: editing.version,
              ...parsed.data,
            }
          : null
    if (!input) return

    save.mutate(input, {
      onSuccess: (specialty) => {
        setEntries((current) => {
          if (operation === "create") return [...current, specialty]
          return current.map((entry) =>
            entry.id === specialty.id ? specialty : entry
          )
        })
        if (operation === "create") form.reset()
        setEditing(null)
        setNeedsPassword(false)
        router.refresh()
      },
      onError: (error) => {
        if (error instanceof ApiError && error.status === 423) {
          setNeedsPassword(true)
        }
      },
    })
  }

  async function unlock(password: string) {
    setConfirming(true)
    try {
      await confirmAdminPassword(password)
      setNeedsPassword(false)
    } catch (error) {
      save.reset()
      setValidationError(message(error))
    } finally {
      setConfirming(false)
    }
  }

  return (
    <div className="space-y-6">
      <form
        onSubmit={(event) => submit(event, "create")}
        className="grid gap-3 rounded-2xl bg-muted/40 p-4 shadow-sm shadow-foreground/5 sm:grid-cols-4"
      >
        <Input
          name="name"
          aria-label="New specialty name"
          placeholder="Name"
          required
        />
        <Input
          name="code"
          aria-label="New specialty code"
          placeholder="Code"
          required
        />
        <Input
          name="slug"
          aria-label="New specialty slug"
          placeholder="Slug (optional)"
        />
        <Button
          loading={save.isPending}
          type="submit"
          disabled={save.isPending}
        >
          {save.isPending ? "Saving…" : "Add specialty"}
        </Button>
      </form>

      {entries.length ? (
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Name</TableHead>
              <TableHead>Code</TableHead>
              <TableHead>Status</TableHead>
              <TableHead>Actions</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {entries.map((entry) => (
              <TableRow key={entry.id}>
                {editing?.id === entry.id ? (
                  <TableCell colSpan={4}>
                    <form
                      onSubmit={(event) => submit(event, "update")}
                      className="grid gap-3 sm:grid-cols-5"
                    >
                      <Input
                        name="name"
                        aria-label="Specialty name"
                        defaultValue={entry.name}
                        required
                      />
                      <Input
                        name="code"
                        aria-label="Specialty code"
                        defaultValue={entry.code}
                        required
                      />
                      <Input
                        name="slug"
                        aria-label="Specialty slug"
                        defaultValue={entry.slug}
                      />
                      <NativeSelect
                        name="status"
                        defaultValue={entry.status}
                        aria-label="Specialty status"
                      >
                        <NativeSelectOption value="active">
                          Active
                        </NativeSelectOption>
                        <NativeSelectOption value="inactive">
                          Inactive
                        </NativeSelectOption>
                      </NativeSelect>
                      <div className="flex gap-2">
                        <Button
                          type="submit"
                          size="sm"
                          disabled={save.isPending}
                        >
                          Save
                        </Button>
                        <Button
                          type="button"
                          size="sm"
                          variant="outline"
                          onClick={() => setEditing(null)}
                        >
                          Cancel
                        </Button>
                      </div>
                    </form>
                  </TableCell>
                ) : (
                  <>
                    <TableCell className="font-medium">{entry.name}</TableCell>
                    <TableCell>{entry.code}</TableCell>
                    <TableCell>
                      <Badge
                        variant={
                          entry.status === "active" ? "default" : "secondary"
                        }
                      >
                        {entry.status}
                      </Badge>
                    </TableCell>
                    <TableCell>
                      <Button
                        type="button"
                        size="sm"
                        variant="outline"
                        onClick={() => setEditing(entry)}
                      >
                        Edit
                      </Button>
                    </TableCell>
                  </>
                )}
              </TableRow>
            ))}
          </TableBody>
        </Table>
      ) : (
        <p className="text-sm text-muted-foreground">No specialties found.</p>
      )}

      {validationError || save.isError ? (
        <p role="alert" className="text-sm text-destructive">
          {validationError || message(save.error)}
        </p>
      ) : null}
      {save.isSuccess ? (
        <p role="status" className="text-sm text-primary">
          Specialty saved.
        </p>
      ) : null}
      {needsPassword ? (
        <div className="space-y-2">
          <p className="text-sm text-muted-foreground">
            Confirm your password to make this catalog change, then retry save.
          </p>
          <PasswordConfirmForm
            disabled={confirming}
            onConfirm={(value) => void unlock(value)}
          />
        </div>
      ) : null}
    </div>
  )
}
