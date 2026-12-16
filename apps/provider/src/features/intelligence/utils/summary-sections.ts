/** The parts of a clinical summary, in reading order. */
export const summarySections = [
  {
    label: "Overview",
    icon: "activity",
    title: "No overview to show",
    description:
      "Documented clinical information will be brought together here.",
  },
  {
    label: "Conditions",
    icon: "clipboard-check",
    title: "No conditions to show",
    description: "Documented conditions and diagnoses will be listed here.",
  },
  {
    label: "Medications",
    icon: "pill",
    title: "No medications to show",
    description: "Medications in the clinical record will be listed here.",
  },
  {
    label: "Allergies",
    icon: "alert",
    title: "No allergies to show",
    description:
      "Documented allergies and reactions will be listed here. An empty list does not mean the patient has none.",
  },
  {
    label: "Observations",
    icon: "thermometer",
    title: "No observations to show",
    description: "Vital signs and measurements will be listed here.",
  },
  {
    label: "Encounters",
    icon: "calendar",
    title: "No encounters to show",
    description: "Documented visits will be listed here.",
  },
] as const
