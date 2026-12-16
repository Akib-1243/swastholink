import { describe, expect, it } from "vitest"
import { parseConsultationList } from "@/features/consultations/schemas/consultation-list"

const row = (digit: number) => ({
  id: `0000000${digit}-0000-4000-8000-000000000000`,
  modality: "video",
  status: "scheduled",
})

describe("consultation list", () => {
  it("keeps the known fields and works out the next page", () => {
    const meta = { page: 1, per_page: 2, total: 3 }
    expect(
      parseConsultationList(
        { data: [{ ...row(1), note: "private" }, row(2)], meta },
        1,
        2
      )
    ).toEqual({ data: [row(1), row(2)], hasNext: true })
    expect(parseConsultationList({ data: [row(1)] }, 1, 2).hasNext).toBe(false)
  })

  it.each([
    ["no list", {}],
    ["too many rows", { data: [row(1), row(2), row(3)] }],
    ["a repeated row", { data: [row(1), row(1)] }],
    ["a bad id", { data: [{ ...row(1), id: "1" }] }],
    ["an empty status", { data: [{ ...row(1), status: " " }] }],
    ["another page", { data: [], meta: { page: 2, per_page: 2 } }],
    [
      "a total that is too small",
      {
        data: [row(1), row(2)],
        meta: { page: 1, per_page: 2, total: 1 },
      },
    ],
  ])("refuses %s", (_, value) => {
    expect(() => parseConsultationList(value, 1, 2)).toThrow()
  })
})
