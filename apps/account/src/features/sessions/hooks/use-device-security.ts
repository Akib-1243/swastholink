import { ApiError } from "@swastholink/api-client"
import { useQuery } from "@tanstack/react-query"
import { useState } from "react"
import {
  confirmPassword as confirmPasswordRequest,
  getDevices,
  removeDevice as removeDeviceRequest,
} from "../api/device-actions"
import type { DeviceNotice } from "../types/device-security"

/** Device data plus its removal action, including the password step it may need. */
export function useDeviceSecurity() {
  const { data, isPending, isError, refetch } = useQuery({
    queryKey: ["auth", "devices"],
    queryFn: getDevices,
  })
  const [notice, setNotice] = useState<DeviceNotice | null>(null)
  const [needsPassword, setNeedsPassword] = useState(false)
  const [pending, setPending] = useState(false)

  async function run(
    action: () => Promise<string>,
    describe: (error: unknown) => string
  ) {
    setPending(true)
    setNotice(null)
    try {
      setNotice({ tone: "success", title: await action() })
    } catch (error) {
      setNotice({ tone: "error", title: describe(error) })
    } finally {
      setPending(false)
    }
  }

  return {
    data: data ?? [],
    loading: isPending,
    failed: isError,
    reload: () => void refetch(),
    notice,
    needsPassword,
    pending,
    confirmPassword: (password: string) =>
      run(
        async () => {
          await confirmPasswordRequest(password)
          setNeedsPassword(false)
          return "Identity confirmed. You may now remove devices."
        },
        (error) =>
          error instanceof ApiError
            ? error.message
            : "Password confirmation failed."
      ),
    removeDevice: (id: string) =>
      run(
        async () => {
          await removeDeviceRequest(id)
          void refetch()
          return "Device removed and signed out."
        },
        (error) => {
          if (error instanceof ApiError && error.status === 403) {
            setNeedsPassword(true)
            return "Please confirm your password before removing a device."
          }
          if (
            error instanceof ApiError &&
            (error.status === 409 || error.status === 404)
          ) {
            if (error.status === 404) void refetch()
            return error.message
          }
          return "Unable to remove the device."
        }
      ),
  }
}
