import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { SpecialtyCatalogEditor } from "@/features/governance/components/specialty-catalog-editor"

const mocks = vi.hoisted(() => ({
  mutate: vi.fn(),
  refresh: vi.fn(),
}))

vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: mocks.refresh }),
}))
vi.mock("@/features/governance/hooks/use-save-specialty", () => ({
  useSaveSpecialty: () => ({
    mutate: mocks.mutate,
    isPending: false,
    isError: false,
    isSuccess: false,
    error: undefined,
  }),
}))

afterEach(() => {
  cleanup()
  mocks.mutate.mockReset()
  mocks.refresh.mockReset()
})

it("validates and sends a new specialty through the catalog mutation", () => {
  render(<SpecialtyCatalogEditor initialEntries={[]} />)

  fireEvent.change(screen.getByLabelText("New specialty name"), {
    target: { value: "Synthetic specialty" },
  })
  fireEvent.change(screen.getByLabelText("New specialty code"), {
    target: { value: "SYNTH" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Add specialty" }))

  expect(mocks.mutate).toHaveBeenCalledWith(
    {
      operation: "create",
      code: "SYNTH",
      name: "Synthetic specialty",
      slug: undefined,
    },
    expect.objectContaining({ onSuccess: expect.any(Function) })
  )
})
