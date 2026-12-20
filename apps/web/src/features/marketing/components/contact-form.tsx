"use client"

import type { ContactTopic } from "@swastholink/contracts"
import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Button } from "@swastholink/ui/components/button"
import {
  Field,
  FieldError,
  FieldGroup,
  FieldLabel,
} from "@swastholink/ui/components/field"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useState, type FormEvent } from "react"
import { useSendContactMessage } from "../hooks/use-send-contact-message"
import { sendContactMessageSchema } from "../schemas/send-contact-message"
import { contactTopicOptions } from "../utils/contact-topics"

type FieldName = "name" | "email" | "topic" | "body"

/** Checks the fields in the browser first, then shows any errors Laravel returns. */
export function ContactForm({
  topic = "general",
}: {
  readonly topic?: ContactTopic
}) {
  const contact = useSendContactMessage()
  const [localErrors, setLocalErrors] = useState<
    Partial<Record<FieldName, string>>
  >({})

  async function onSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const form = event.currentTarget
    const data = new FormData(form)
    const parsed = sendContactMessageSchema.safeParse({
      name: data.get("name"),
      email: data.get("email"),
      topic: data.get("topic"),
      body: data.get("body"),
    })
    if (!parsed.success) {
      const errors: Partial<Record<FieldName, string>> = {}
      for (const issue of parsed.error.issues) {
        const name = issue.path[0] as FieldName
        errors[name] ??= issue.message
      }
      setLocalErrors(errors)
      form
        .querySelector<HTMLElement>(`[name="${Object.keys(errors)[0]}"]`)
        ?.focus()
      return
    }
    setLocalErrors({})
    if (await contact.submit(parsed.data)) form.reset()
  }

  const errorFor = (name: FieldName) =>
    localErrors[name] ?? contact.fieldErrors[name]?.[0]

  if (contact.succeeded) {
    return (
      <Alert role="status">
        <AlertTitle>Message sent</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>
            Thank you. We have received your message and will reply by email.
          </p>
          <Button variant="outline" size="sm" onClick={() => contact.reset()}>
            Send another message
          </Button>
        </AlertDescription>
      </Alert>
    )
  }

  const field = (name: FieldName) => ({
    id: `contact-${name}`,
    name,
    "aria-invalid": errorFor(name) ? true : undefined,
    "aria-describedby": errorFor(name) ? `contact-${name}-error` : undefined,
  })

  return (
    <form
      noValidate
      onSubmit={onSubmit}
      aria-busy={contact.pending}
      className="space-y-6"
    >
      {contact.error ? (
        <Alert variant="destructive">
          <AlertDescription>{contact.error}</AlertDescription>
        </Alert>
      ) : null}
      <FieldGroup>
        <div className="grid gap-6 sm:grid-cols-2">
          <Field data-invalid={Boolean(errorFor("name"))}>
            <FieldLabel htmlFor="contact-name">Name</FieldLabel>
            <Input
              {...field("name")}
              autoComplete="name"
              maxLength={150}
              required
            />
            <FieldError id="contact-name-error">{errorFor("name")}</FieldError>
          </Field>
          <Field data-invalid={Boolean(errorFor("email"))}>
            <FieldLabel htmlFor="contact-email">Email</FieldLabel>
            <Input
              {...field("email")}
              type="email"
              autoComplete="email"
              maxLength={254}
              required
            />
            <FieldError id="contact-email-error">
              {errorFor("email")}
            </FieldError>
          </Field>
        </div>
        <Field data-invalid={Boolean(errorFor("topic"))}>
          <FieldLabel htmlFor="contact-topic">Topic</FieldLabel>
          <NativeSelect
            {...field("topic")}
            defaultValue={topic}
            className="w-full sm:w-72"
          >
            {contactTopicOptions.map((option) => (
              <NativeSelectOption key={option.value} value={option.value}>
                {option.label}
              </NativeSelectOption>
            ))}
          </NativeSelect>
          <FieldError id="contact-topic-error">{errorFor("topic")}</FieldError>
        </Field>
        <Field data-invalid={Boolean(errorFor("body"))}>
          <FieldLabel htmlFor="contact-body">Message</FieldLabel>
          <Textarea {...field("body")} rows={6} maxLength={4000} required />
          <FieldError id="contact-body-error">{errorFor("body")}</FieldError>
        </Field>
      </FieldGroup>
      <p className="text-sm text-muted-foreground">
        Do not include health records or other medical details in this form.
      </p>
      <Button
        loading={contact.pending}
        type="submit"
        size="lg"
        disabled={contact.pending}
      >
        {contact.pending ? "Sending…" : "Send message"}
      </Button>
    </form>
  )
}
