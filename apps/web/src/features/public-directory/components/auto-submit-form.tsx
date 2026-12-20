"use client"

import Form from "next/form"
import type { ComponentProps, FormEvent } from "react"

/**
 * A GET form that sends itself as soon as a choice changes. Text boxes wait
 * for Enter or the Apply button. It is Next.js `Form`, so the new results
 * arrive without reloading the page and the page keeps its scroll position;
 * without JavaScript it is still an ordinary form.
 */
export function AutoSubmitForm(props: ComponentProps<typeof Form>) {
  function submitOnChoice(event: FormEvent<HTMLFormElement>) {
    const target = event.target
    if (
      target instanceof HTMLInputElement &&
      (target.type === "text" || target.type === "search")
    )
      return
    event.currentTarget.requestSubmit()
  }
  return <Form scroll={false} {...props} onChange={submitOnChoice} />
}
