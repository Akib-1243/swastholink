import { describe, expect, it } from "vitest"
import { parsePageNumber } from "@/features/consultations/utils/parse-page-number"

describe("consultation page number", () => {
  it("starts at the first page and accepts the allowed range", () => {
    expect(parsePageNumber(undefined)).toBe(1)
    expect(parsePageNumber("7")).toBe(7)
    expect(parsePageNumber("100000")).toBe(100000)
  })

  it.each(["0", "-1", "1.5", "abc", "", "100001", "9".repeat(400), ["1", "2"]])(
    "rejects %j",
    (value) => {
      expect(parsePageNumber(value)).toBeNull()
    }
  )
})
