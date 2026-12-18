"use client"

import type { ComponentProps, FormEvent } from "react"

/**
 * A plain GET form that sends itself as soon as a choice changes. Text boxes
 * wait for Enter or the Apply button, and the form still works without
 * JavaScript because it stays an ordinary form.
 */
export function AutoSubmitForm(props: ComponentProps<"form">) {
  function submitOnChoice(event: FormEvent<HTMLFormElement>) {
    const target = event.target
    if (target instanceof HTMLInputElement && (target.type === "text" || target.type === "search")) return
    event.currentTarget.requestSubmit()
  }
  return <form {...props} onChange={submitOnChoice} />
}
