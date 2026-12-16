import { afterEach, expect, it, vi } from "vitest"
import { formatBirthDate } from "@/features/patient-profile/utils/format-birth-date"

afterEach(() => vi.unstubAllEnvs())

it.each(["America/Los_Angeles", "UTC", "Asia/Dhaka"])(
  "keeps the same day in %s",
  (zone) => {
    vi.stubEnv("TZ", zone)
    expect(formatBirthDate("1990-05-01")).toBe("1 May 1990")
  }
)
