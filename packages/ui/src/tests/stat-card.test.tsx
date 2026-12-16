import { describe, expect, it } from "vitest"
import { render, screen } from "@testing-library/react"
import { StatCard } from "../components/stat-card"

describe("StatCard", () => {
  it("names a missing number instead of showing 0", () => {
    render(<StatCard label="Total patients" />)
    expect(screen.getByText("Not available")).toBeTruthy()
    expect(screen.queryByText("0")).toBeNull()
  })

  it("shows a real zero", () => {
    render(<StatCard label="Total patients" value={0} />)
    expect(screen.getByText("0")).toBeTruthy()
    expect(screen.queryByText("Not available")).toBeNull()
  })
})
