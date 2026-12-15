import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { ApiError } from "@swastholink/api-client"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"

const api = vi.hoisted(() => ({
  list: vi.fn(),
  approve: vi.fn(),
  reject: vi.fn(),
  confirmPassword: vi.fn(),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: {
    platform: {
      verification: {
        list: api.list,
        approve: api.approve,
        reject: api.reject,
      },
      auth: { confirmPassword: api.confirmPassword },
    },
  },
}))

beforeEach(() => {
  vi.resetAllMocks()
  api.list.mockResolvedValue({
    data: [
      {
        id: "request-1",
        subjectType: "professional",
        subjectId: "7",
        status: "submitted",
      },
    ],
    meta: { page: 1, perPage: 50, total: 1 },
  })
})
afterEach(cleanup)

function renderQueue() {
  render(
    <VerificationReviewQueue
      title="Professionals"
      description="Review"
      subjectType="professional"
    />
  )
}

it("approves with the reason code the API accepts", async () => {
  api.approve.mockResolvedValue({})
  renderQueue()
  fireEvent.click(await screen.findByRole("button", { name: "Approve" }))
  await waitFor(() =>
    expect(api.approve).toHaveBeenCalledWith("request-1", "verified_synthetic")
  )
  await screen.findByText("Verification request approved.")
})

it("rejects with the reason the reviewer selected", async () => {
  api.reject.mockResolvedValue({})
  renderQueue()
  fireEvent.change(await screen.findByLabelText("Rejection reason"), {
    target: { value: "expired" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Reject" }))
  await waitFor(() =>
    expect(api.reject).toHaveBeenCalledWith("request-1", "expired")
  )
})

it("asks for the password when the confirmation has expired", async () => {
  api.approve.mockRejectedValue(new ApiError(403))
  api.confirmPassword.mockResolvedValue({})
  renderQueue()
  fireEvent.click(await screen.findByRole("button", { name: "Approve" }))
  fireEvent.change(
    await screen.findByLabelText("Current password", { selector: "input" }),
    { target: { value: "synthetic-password" } }
  )
  fireEvent.click(screen.getByRole("button", { name: "Confirm password" }))
  await waitFor(() =>
    expect(api.confirmPassword).toHaveBeenCalledWith("synthetic-password")
  )
  await screen.findByText(/Password confirmed/)
})
