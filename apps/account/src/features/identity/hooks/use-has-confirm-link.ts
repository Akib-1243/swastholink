import { useEffect, useState } from "react"
import { readConfirmLink } from "../utils/read-confirm-link"

export function useHasConfirmLink() {
  const [present, setPresent] = useState(false)
  useEffect(() => {
    const check = () =>
      setPresent(readConfirmLink(window.location.hash) !== null)
    check()
    window.addEventListener("hashchange", check)
    return () => window.removeEventListener("hashchange", check)
  }, [])
  return present
}
