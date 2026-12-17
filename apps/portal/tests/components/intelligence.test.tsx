import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, it, vi, expect } from "vitest"
import { IntelligenceActivity } from "@/features/intelligence"
const api = vi.hoisted(() => ({
  listApprovedTasks: vi.fn(),
  approvedTask: vi.fn(),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { sharedServices: { documents: api } },
}))
afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})
it("checks access before linking to the approved document", async () => {
  const item = {
    id: "task",
    title: "Synthetic image",
    model_key: "OCR",
    document_id: "doc",
  }
  api.listApprovedTasks.mockResolvedValue({ items: [item], more: false })
  api.approvedTask.mockResolvedValue(item)
  render(<IntelligenceActivity />)
  fireEvent.click(await screen.findByText("View details"))
  expect(
    (await screen.findByText("Open reviewed document")).getAttribute("href")
  ).toBe("/documents/doc")
  expect(api.approvedTask).toHaveBeenCalledWith("task")
})
it("does not expose a link after access changes", async () => {
  api.listApprovedTasks.mockResolvedValue({
    items: [{ id: "task", title: "Synthetic image" }],
    more: false,
  })
  api.approvedTask.mockRejectedValue(new Error("expired"))
  render(<IntelligenceActivity />)
  fireEvent.click(await screen.findByText("View details"))
  expect(await screen.findByRole("alert")).toBeTruthy()
  expect(screen.queryByRole("link")).toBeNull()
})
