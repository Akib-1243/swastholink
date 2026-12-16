import { ApiError } from "@swastholink/api-client"
import { useQuery } from "@tanstack/react-query"
import { useState } from "react"
import { getSessionSecurity } from "../api/get-session-security"
import {
  confirmPassword,
  revokeOtherSessions,
  revokeSession,
} from "../api/session-actions"
import type { SessionNotice } from "../types/session-security"

/** Session data plus the actions on it, including the password step they may need. */
export function useSessionSecurity() {
  const { data, isPending, isError, refetch } = useQuery({
    queryKey: ["session-security"],
    queryFn: getSessionSecurity,
  })
  const [notice, setNotice] = useState<SessionNotice | null>(null)
  const [needsPassword, setNeedsPassword] = useState(false)
  const [pending, setPending] = useState(false)

  async function run(
    action: () => Promise<string>,
    describe: (err: unknown) => string
  ) {
    setPending(true)
    setNotice(null)
    try {
      setNotice({ tone: "success", title: await action() })
    } catch (err) {
      setNotice({ tone: "error", title: describe(err) })
    } finally {
      setPending(false)
    }
  }

  function revoke(action: () => Promise<string>, failure: string) {
    return run(
      async () => {
        const message = await action()
        void refetch()
        return message
      },
      (err) => {
        if (!(err instanceof ApiError && err.status === 403)) return failure
        setNeedsPassword(true)
        return "Please confirm your password before revoking sessions."
      }
    )
  }

  return {
    data,
    loading: isPending,
    failed: isError,
    reload: () => void refetch(),
    notice,
    needsPassword,
    pending,
    confirmPassword: (password: string) =>
      run(
        async () => {
          await confirmPassword(password)
          setNeedsPassword(false)
          return "Identity confirmed. You may now revoke sessions."
        },
        (err) =>
          err instanceof ApiError
            ? err.message
            : "Password confirmation failed."
      ),
    revokeOne: (handle: string) =>
      revoke(async () => {
        await revokeSession(handle)
        return "Session revoked."
      }, "Unable to revoke session."),
    revokeOthers: () =>
      revoke(async () => {
        return `Revoked ${await revokeOtherSessions()} other session(s).`
      }, "Unable to revoke other sessions."),
  }
}
