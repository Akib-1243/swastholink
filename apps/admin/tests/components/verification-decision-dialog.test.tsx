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

const request = {
  id: "request-1",
  subjectType: "professional",
  subjectId: "7",
  subjectName: "Dr. Synthetic",
  subjectCategory: "lab_specialist",
  subjectVerified: false,
  credential: {
    issuer: "BMDC",
    credentialType: "medical_license",
    identifier: "SYNTH-1",
  },
  requestedByMe: false,
  status: "submitted",
  reasonCode: null,
  decisionAt: null,
  createdAt: "2026-12-15T07:00:00Z",
}
function respond(changes: Partial<typeof request> = {}, total = 1) {
  api.list.mockImplementation((page: number) =>
    Promise.resolve({
      data: [{ ...request, ...changes }],
      meta: { page, perPage: 20, total },
    })
  )
}

beforeEach(() => {
  vi.resetAllMocks()
  respond()
})
afterEach(cleanup)

function renderQueue(status?: "approved") {
  render(
    <VerificationReviewQueue
      title="Professionals"
      description="Review"
      subjectType="professional"
      status={status}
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

it("shows who and what is being reviewed", async () => {
  renderQueue()
  await screen.findByText("Dr. Synthetic")
  for (const text of ["lab specialist", "BMDC", "medical license", "SYNTH-1"])
    expect(screen.getByText(text)).toBeTruthy()
})

it("hides decisions on the reviewer's own request", async () => {
  respond({ requestedByMe: true })
  renderQueue()
  await screen.findByText(/Another reviewer must decide/)
  expect(screen.queryByRole("button", { name: "Approve" })).toBeNull()
  expect(screen.queryByRole("button", { name: "Reject" })).toBeNull()
})

it("filters and pages on the server", async () => {
  respond({}, 45)
  renderQueue()
  fireEvent.click(await screen.findByRole("button", { name: "Next" }))
  await waitFor(() =>
    expect(api.list).toHaveBeenLastCalledWith(2, 20, {
      subjectType: "professional",
      status: undefined,
    })
  )
  fireEvent.change(screen.getByLabelText("Status"), {
    target: { value: "rejected" },
  })
  await waitFor(() =>
    expect(api.list).toHaveBeenLastCalledWith(1, 20, {
      subjectType: "professional",
      status: "rejected",
    })
  )
})

it("flags an approval that no longer stands", async () => {
  respond({ status: "approved" })
  renderQueue("approved")
  await screen.findByText("No longer verified")
  expect(screen.queryByLabelText("Status")).toBeNull()
})
