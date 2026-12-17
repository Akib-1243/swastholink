import {
  render,
  fireEvent,
  screen,
  waitFor,
  cleanup,
} from "@testing-library/react"
import { afterEach, it, expect, vi } from "vitest"
import { FictionalAssistant } from "@/features/intelligence"
const api = vi.hoisted(() => ({
  list: vi.fn(),
  run: vi.fn(),
  rate: vi.fn(),
  result: vi.fn(),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { intelligence: { examples: api } },
}))
afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})
it("loads the scoped result and submits a single feedback choice", async () => {
  const workspace = "workspace"
  const row = {
    id: "first",
    fixture: "complete",
    workflow_key: "assistant",
    created_at: "2030-01-01",
    conversation_id: "first",
    feedback: null,
  }
  api.list
    .mockResolvedValueOnce([])
    .mockResolvedValueOnce([row])
    .mockResolvedValue([{ ...row, feedback: "helpful" }])
  api.run.mockResolvedValue({ id: "first" })
  api.result.mockResolvedValue({
    id: "first",
    output: "A12",
    status: "supported",
    source_refs: ["synthetic:report#L1"],
  })
  api.rate.mockResolvedValue({ ...row, feedback: "helpful" })
  render(<FictionalAssistant workspace={workspace} />)
  fireEvent.click(await screen.findByText("Run example"))
  expect(await screen.findByText("A12")).toBeTruthy()
  expect(api.run).toHaveBeenCalledWith(
    "conversation",
    "complete",
    workspace,
    undefined
  )
  expect(api.result).toHaveBeenCalledWith("conversation", "first", workspace)
  fireEvent.click(screen.getByText("helpful"))
  await waitFor(() =>
    expect(api.rate).toHaveBeenCalledWith("first", "helpful", workspace)
  )
  expect(await screen.findByText(/Feedback saved/)).toBeTruthy()
})
it("hides the runner when access is denied", async () => {
  api.list.mockRejectedValue(new Error("denied"))
  render(<FictionalAssistant workspace={"workspace"} />)
  expect(await screen.findByRole("alert")).toBeTruthy()
  expect(screen.queryByText("Run example")).toBeNull()
})

it("uses the clinician's scoped read endpoint for summary checks", async () => {
  api.list.mockResolvedValue([])
  render(
    <FictionalAssistant workspace="workspace" initial="clinical_intelligence" />
  )
  await screen.findByText("Run example")
  expect(api.list).toHaveBeenCalledWith("support", "workspace")
  expect(screen.queryByText("Start a conversation")).toBeNull()
})
