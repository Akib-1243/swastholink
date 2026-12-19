"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Label } from "@swastholink/ui/components/label"
import { Textarea } from "@swastholink/ui/components/textarea"
import { useRouter } from "next/navigation"
import { useState, type FormEvent } from "react"
import { useReplyToSupportTicket } from "../hooks/use-reply-to-support-ticket"
import { supportReplySchema } from "../schemas/support"

export function SupportReplyForm({ ticketId }: { readonly ticketId: string }) {
  const router = useRouter()
  const reply = useReplyToSupportTicket()
  const [problem, setProblem] = useState("")
  const [sent, setSent] = useState(false)
  const [body, setBody] = useState("")

  async function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (reply.isPending) return
    setProblem("")
    setSent(false)

    const parsed = supportReplySchema.safeParse({ body })
    if (!parsed.success) {
      setProblem(parsed.error.issues[0]?.message ?? "Check the message.")
      return
    }

    try {
      await reply.mutateAsync({ id: ticketId, body: parsed.data.body })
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
      className="space-y-4 rounded-2xl border border-border/70 bg-card/90 p-4 shadow-sm sm:p-5"
      onSubmit={submit}
      aria-label="Reply to support"
    >
      <div className="space-y-2">
        <Label htmlFor="support-reply-body">Your message</Label>
        <Textarea
          id="support-reply-body"
          name="body"
          value={body}
          onChange={(event) => setBody(event.target.value)}
          required
          maxLength={5000}
          rows={4}
          className="min-h-24"
          aria-describedby="support-reply-hint"
        />
        <p id="support-reply-hint" className="text-sm text-muted-foreground">
          Add anything else that would help us answer.
        </p>
      </div>

      {problem && <p role="alert">{problem}</p>}
      {sent && <p role="status">Your message was sent.</p>}

      <Button
        type="submit"
        disabled={reply.isPending}
        className="min-h-11 sm:min-h-9"
      >
        {reply.isPending ? "Sending..." : "Send message"}
      </Button>
    </form>
  )
}
