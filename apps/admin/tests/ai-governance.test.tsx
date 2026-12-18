import {
  render,
  fireEvent,
  screen,
  waitFor,
  cleanup,
} from "@testing-library/react"
import { it, expect, vi, afterEach } from "vitest"
import { AiGovernance } from "@/features/governance"
const api = vi.hoisted(() => ({
  reviews: vi.fn(),
  workflows: vi.fn(),
  run: vi.fn(),
  settings: vi.fn(),
  record: vi.fn(),
  change: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { intelligence: { governance: api } },
}))
afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})
it("requires a current decision before enabling the local task", async () => {
  api.settings.mockResolvedValue([
    { id: "s", version: 2, task_type: "assistant", enabled: false },
  ])
  api.reviews
    .mockResolvedValueOnce([])
    .mockResolvedValue([{ id: "r", decision: "approved", revision: 1 }])
  render(<AiGovernance />)
  const enable = await screen.findByText("Enable local setting")
  expect(enable.hasAttribute("disabled")).toBe(true)
  fireEvent.click(screen.getByText("Approve"))
  await waitFor(() => expect(enable.hasAttribute("disabled")).toBe(false))
  fireEvent.click(enable)
  await waitFor(() =>
    expect(api.change).toHaveBeenCalledWith("s", 2, true, "r")
  )
})
it("hides actions if denied", async () => {
  api.settings.mockRejectedValue(new Error("denied"))
  render(<AiGovernance />)
  expect(await screen.findByRole("alert")).toBeTruthy()
  expect(screen.queryByText("Approve")).toBeNull()
})

it("runs only a selected fixed fixture for an enabled policy", async () => {
  api.settings.mockResolvedValue([
    { id: "s", version: 2, task_type: "assistant", enabled: true },
  ])
  api.reviews.mockResolvedValue([
    { id: "r", decision: "approved", revision: 1 },
  ])
  api.workflows.mockResolvedValue([])
  api.run.mockResolvedValue({
    status: "supported",
    output: "A12",
    source_refs: ["synthetic:report#L1"],
  })
  render(<AiGovernance />)
  fireEvent.click(await screen.findByText("Run synthetic check"))
  expect(await screen.findByText("A12")).toBeTruthy()
  expect(api.run).toHaveBeenCalledWith("assistant", "complete", undefined)
})
