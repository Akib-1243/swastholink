import type { ContactTopic } from "@swastholink/contracts"

export const contactTopicOptions: readonly {
  readonly value: ContactTopic
  readonly label: string
}[] = [
  { value: "general", label: "General question" },
  { value: "partner", label: "Partnership" },
  { value: "press", label: "Press and media" },
  { value: "career", label: "Careers" },
  { value: "other", label: "Something else" },
]

export function isContactTopic(value: unknown): value is ContactTopic {
  return contactTopicOptions.some((option) => option.value === value)
}
