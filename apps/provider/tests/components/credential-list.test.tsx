import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { CredentialList } from "@/features/credentials/components/credential-list"

const mocks = vi.hoisted(() => ({
  credentials: {
    isPending: false,
    isError: false,
    data: { data: [], meta: { page: 1, perPage: 10, total: 0 } },
    error: undefined,
    refetch: vi.fn(),
  },
  create: {
    mutate: vi.fn(),
    isPending: false,
    isSuccess: false,
    isError: false,
    error: undefined,
  },
  submit: {
    mutate: vi.fn(),
    isPending: false,
    isSuccess: false,
    isError: false,
    error: undefined,
  },
}))

vi.mock("@/features/credentials/hooks/use-professional-credentials", () => ({
  useProfessionalCredentials: () => mocks.credentials,
  useCreateCredential: () => mocks.create,
  useSubmitCredential: () => mocks.submit,
}))

afterEach(() => {
  cleanup()
  mocks.create.mutate.mockReset()
  mocks.submit.mutate.mockReset()
})

it("creates credential metadata and resets the form after success", () => {
  render(<CredentialList />)
  fireEvent.change(screen.getByLabelText("Issuer"), {
    target: { value: "Synthetic licensing board" },
  })
  fireEvent.change(screen.getByLabelText("Credential type"), {
    target: { value: "medical_license" },
  })
  fireEvent.change(screen.getByLabelText("Identifier"), {
    target: { value: "SYNTH-123" },
  })
  fireEvent.click(
    screen.getByRole("button", { name: "Save credential details" })
  )

  expect(mocks.create.mutate).toHaveBeenCalledWith(
    {
      issuer: "Synthetic licensing board",
      credentialType: "medical_license",
      identifier: "SYNTH-123",
    },
    expect.objectContaining({ onSuccess: expect.any(Function) })
  )
  const [, options] = mocks.create.mutate.mock.calls[0]!
  options.onSuccess()
  expect((screen.getByLabelText("Issuer") as HTMLInputElement).value).toBe("")
})
