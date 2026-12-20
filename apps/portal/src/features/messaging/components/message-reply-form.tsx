"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Label } from "@swastholink/ui/components/label"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { Textarea } from "@swastholink/ui/components/textarea"
import { icons } from "@swastholink/ui/icons"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { useReplyToMessageThread } from "../hooks/use-reply-to-message-thread"
import { messageReplySchema } from "../schemas/messaging"

export function MessageReplyForm({ threadId }: { readonly threadId: string }) {
  const router = useRouter()
  const reply = useReplyToMessageThread()
  const [problem, setProblem] = useState("")
  const [sent, setSent] = useState(false)
  const [body, setBody] = useState("")

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (reply.isPending) return
    setProblem("")
    setSent(false)

    const parsed = messageReplySchema.safeParse({ body })
    if (!parsed.success) {
      setProblem(parsed.error.issues[0]?.message ?? "Check the message.")
      return
    }

    try {
      await reply.mutateAsync({ id: threadId, body: parsed.data.body })
      setBody("")
      setSent(true)
      router.refresh()
    } catch (error) {
      if (
        error instanceof ApiError &&
        (error.status === 401 || error.status === 419)
      ) {
        setProblem("Your session expired. Sign in again to send your message.")
      } else {
        setProblem("Your message could not be sent. Please try again.")
      }
    }
  }

  return (
    <form
      className="space-y-4 rounded-2xl bg-card p-4 shadow-sm shadow-foreground/5 sm:p-5"
      onSubmit={submit}
      aria-label="Reply"
    >
      <div className="space-y-2">
        <Label htmlFor="message-reply-body">Your message</Label>
        <Textarea
          id="message-reply-body"
          name="body"
          value={body}
          onChange={(event) => setBody(event.target.value)}
          required
          maxLength={5000}
          rows={4}
          className="min-h-24"
          aria-describedby="message-reply-hint"
        />
        <p id="message-reply-hint" className="text-sm text-muted-foreground">
          Your message goes to the people on this conversation.
        </p>
      </div>

      {problem && (
        <p
          role="alert"
          className="flex items-start gap-2 rounded-lg bg-destructive/10 px-3 py-2 text-sm text-destructive"
        >
          <icons.alert className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
          {problem}
        </p>
      )}
      {sent && <StatusBanner tone="success" title="Your message was sent." />}

      <Button
        loading={reply.isPending}
        type="submit"
        disabled={reply.isPending}
        className="min-h-11 sm:min-h-9"
      >
        {reply.isPending ? "Sending..." : "Send message"}
      </Button>
    </form>
  )
}
