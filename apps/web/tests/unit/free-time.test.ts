import { describe, expect, it } from "vitest"
import {
  formatFreeTime,
  groupFreeTimes,
  initialsOf,
} from "@/features/professionals/utils/free-time"

describe("free times", () => {
  const now = new Date("2026-12-20T03:00:00Z") // 9:00 am in Dhaka

  it("names today and tomorrow in Dhaka time", () => {
    expect(formatFreeTime("2026-12-20T08:00:00Z", now)).toBe("Today, 2:00 pm")
    expect(formatFreeTime("2026-12-20T19:30:00Z", now)).toBe(
      "Tomorrow, 1:30 am"
    )
    expect(formatFreeTime("2026-12-22T05:30:00Z", now)).toMatch(
      /^Tue 22 Dec, 11:30 am$/
    )
  })

  it("groups times by Dhaka day in order", () => {
    const groups = groupFreeTimes([
      "2026-12-20T08:00:00Z",
      "2026-12-20T09:00:00Z",
      "2026-12-21T04:00:00Z",
    ])
    expect(groups.map((group) => group.times.length)).toEqual([2, 1])
  })

  it("makes initials without titles", () => {
    expect(initialsOf("Dr. Dora Rahman")).toBe("DR")
    expect(initialsOf("Nila")).toBe("N")
  })
})
