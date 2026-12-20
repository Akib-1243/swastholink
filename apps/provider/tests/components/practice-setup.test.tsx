import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { PracticeProfileForm, PracticeScheduleForm } from "@/features/practice"

const mocks = vi.hoisted(() => ({
  workspaceId: "workspace-synthetic",
  profile: {
    isPending: false,
    isError: false,
    data: {
      id: "profile-synthetic",
      workspaceId: "workspace-synthetic",
      publicName: "Synthetic practice",
      slug: "synthetic-practice",
      summary: "Fictional practice summary",
      publicationStatus: "draft",
      version: 3,
    },
    error: undefined,
    refetch: vi.fn(),
  },
  saveProfile: {
    mutate: vi.fn(),
    isPending: false,
    isSuccess: false,
    isError: false,
    error: undefined,
  },
  plans: {
    isPending: false,
    isError: false,
    data: [
      {
        id: "plan-synthetic",
        version: 1,
        visitMode: "in_person",
        slotMinutes: 30,
        timezone: "Asia/Dhaka",
        status: "active",
        rules: [
          {
            id: "rule-monday",
            weekday: 1,
            startsAt: "09:00:00",
            endsAt: "17:00:00",
            capacity: 1,
            validFrom: "2026-01-01",
            validUntil: null,
          },
        ],
        exceptions: [],
      },
    ],
    error: undefined,
    refetch: vi.fn(),
  },
  saveSchedule: {
    mutate: vi.fn(),
    isPending: false,
    isSuccess: false,
    isError: false,
    error: undefined,
  },
  generateSlots: {
    mutate: vi.fn(),
    isPending: false,
    isSuccess: false,
    isError: false,
    error: undefined,
  },
}))

vi.mock("next/navigation", () => ({
  useParams: () => ({ workspaceId: mocks.workspaceId }),
}))
vi.mock("@/features/practice/hooks/use-workspace-provider-profile", () => ({
  useWorkspaceProviderProfile: () => mocks.profile,
  useSaveWorkspaceProviderProfile: () => mocks.saveProfile,
}))
vi.mock("@/features/practice/hooks/use-schedule-plans", () => ({
  useSchedulePlans: () => mocks.plans,
  useSaveWeeklySchedule: () => mocks.saveSchedule,
  useGenerateScheduleSlots: () => mocks.generateSlots,
}))

afterEach(() => {
  cleanup()
  mocks.saveProfile.mutate.mockReset()
  mocks.saveSchedule.mutate.mockReset()
  mocks.generateSlots.mutate.mockReset()
})

it("loads saved practice details and submits only the supported fields", () => {
  render(<PracticeProfileForm />)

  expect(
    (screen.getByLabelText("Practice name") as HTMLInputElement).value
  ).toBe("Synthetic practice")
  expect(
    (screen.getByLabelText("Contact email") as HTMLInputElement).disabled
  ).toBe(true)
  fireEvent.change(screen.getByLabelText("Practice name"), {
    target: { value: "Updated synthetic practice" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Save profile" }))

  expect(mocks.saveProfile.mutate).toHaveBeenCalledWith({
    profile: mocks.profile.data,
    publicName: "Updated synthetic practice",
    summary: "Fictional practice summary",
  })
})

it("preserves saved weekdays and persists newly added weekly rules", () => {
  render(<PracticeScheduleForm />)

  expect(
    (screen.getByLabelText("Monday start time") as HTMLInputElement).value
  ).toBe("09:00")
  expect(
    (screen.getByLabelText("Slot duration") as HTMLSelectElement).disabled
  ).toBe(true)
  fireEvent.click(screen.getByRole("switch", { name: "Open on Tuesday" }))
  fireEvent.change(screen.getByLabelText("Tuesday start time"), {
    target: { value: "10:00" },
  })
  fireEvent.change(screen.getByLabelText("Tuesday end time"), {
    target: { value: "16:00" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Save weekly hours" }))

  expect(mocks.saveSchedule.mutate).toHaveBeenCalledWith(
    expect.objectContaining({
      plan: mocks.plans.data[0],
      hours: expect.objectContaining({
        Monday: expect.objectContaining({ open: true, start: "09:00" }),
        Tuesday: expect.objectContaining({
          open: true,
          start: "10:00",
          end: "16:00",
        }),
      }),
    })
  )
})
