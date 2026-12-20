"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { Textarea } from "@swastholink/ui/components/textarea"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { useCreateSupportTicket } from "../hooks/use-create-support-ticket"
import { supportTicketCreateSchema } from "../schemas/support"

/** A field's error line under its control. */
function FieldError({
  id,
  message,
}: {
  readonly id: string
  readonly message?: string
}) {
  if (!message) return null
  return (
    <p
      id={id}
      role="alert"
      className="flex items-start gap-1.5 text-sm text-destructive"
    >
      <icons.alert className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
      {message}
    </p>
  )
}

export function NewSupportTicketForm() {
  const router = useRouter()
  const create = useCreateSupportTicket()
  const [problem, setProblem] = useState("")
  const [saved, setSaved] = useState(false)
  const [fieldErrors, setFieldErrors] = useState<
    Record<string, string | undefined>
  >({})

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (create.isPending) return
    setProblem("")
    setSaved(false)
    setFieldErrors({})

    const fields = new FormData(event.currentTarget)
    const parsed = supportTicketCreateSchema.safeParse({
      category: fields.get("category"),
      subject: fields.get("subject"),
      body: fields.get("body"),
    })

    if (!parsed.success) {
      const issue = parsed.error.issues[0]
      setProblem(issue?.message ?? "Check the details.")
      if (issue?.path[0]) {
        setFieldErrors({ [issue.path[0] as string]: issue.message })
      }
      return
    }

    try {
      await create.mutateAsync(parsed.data)
      setSaved(true)
      router.refresh()
    } catch (error) {
      if (error instanceof ApiError && error.status === 422) {
        setFieldErrors({
          category: error.fieldErrors?.category?.[0],
          subject: error.fieldErrors?.subject?.[0],
          body: error.fieldErrors?.body?.[0],
        })
        setProblem("Some details were not accepted. Check the form.")
      } else if (
        error instanceof ApiError &&
        (error.status === 401 || error.status === 419)
      ) {
        setProblem("Your session expired. Sign in again to send your request.")
      } else {
        setProblem("Your request could not be sent. Please try again.")
      }
    }
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle>
          <h2 className="text-base font-semibold">Ask for help</h2>
        </CardTitle>
        <CardDescription>
          Tell us what happened and we will reply here.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <form className="space-y-5" onSubmit={submit} aria-label="Ask for help">
          <fieldset disabled={create.isPending} className="space-y-5">
            <div className="space-y-2">
              <Label htmlFor="support-category">
                What do you need help with?
              </Label>
              <NativeSelect
                id="support-category"
                name="category"
                defaultValue="account"
                className="min-h-11 w-full px-3 text-sm sm:min-h-9"
                aria-invalid={Boolean(fieldErrors.category)}
              >
                <NativeSelectOption value="account">Account</NativeSelectOption>
                <NativeSelectOption value="billing">Billing</NativeSelectOption>
                <NativeSelectOption value="technical">
                  Technical problem
                </NativeSelectOption>
                <NativeSelectOption value="privacy">Privacy</NativeSelectOption>
                <NativeSelectOption value="other">Other</NativeSelectOption>
              </NativeSelect>
              <FieldError
                id="support-category-error"
                message={fieldErrors.category}
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="support-subject">Subject</Label>
              <Input
                id="support-subject"
                name="subject"
                required
                maxLength={200}
                className="min-h-11 sm:min-h-9"
                aria-invalid={Boolean(fieldErrors.subject)}
                aria-describedby={
                  fieldErrors.subject ? "support-subject-error" : undefined
                }
              />
              <FieldError
                id="support-subject-error"
                message={fieldErrors.subject}
              />
            </div>

            <div className="space-y-2">
              <Label htmlFor="support-body">Tell us what happened</Label>
              <Textarea
                id="support-body"
                name="body"
                required
                maxLength={5000}
                rows={5}
                className="min-h-28"
                aria-invalid={Boolean(fieldErrors.body)}
                aria-describedby={
                  fieldErrors.body ? "support-body-error" : "support-body-hint"
                }
              />
              <FieldError id="support-body-error" message={fieldErrors.body} />
              {!fieldErrors.body ? (
                <p
                  id="support-body-hint"
                  className="text-sm text-muted-foreground"
                >
                  Include anything that helps us understand, such as dates and
                  amounts.
                </p>
              ) : null}
            </div>

            {problem && (
              <p
                role="alert"
                className="rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
              >
                {problem}
              </p>
            )}
            {saved && (
              <StatusBanner
                tone="success"
                title="Your request was sent. We will reply here."
              />
            )}

            <Button
              loading={create.isPending}
              type="submit"
              className="min-h-11 sm:min-h-9"
            >
              {create.isPending ? "Sending..." : "Send request"}
            </Button>
          </fieldset>
        </form>
      </CardContent>
    </Card>
  )
}
