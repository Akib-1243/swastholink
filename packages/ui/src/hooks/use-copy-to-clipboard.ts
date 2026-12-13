"use client"
import { useState } from "react"
export function useCopyToClipboard() {
  const [status, setStatus] = useState<
    "idle" | "pending" | "copied" | "failed"
  >("idle")
  async function copy(value: string) {
    setStatus("pending")
    try {
      await navigator.clipboard.writeText(value)
      setStatus("copied")
      return true
    } catch {
      setStatus("failed")
      return false
    }
  }
  return { status, copy }
}
