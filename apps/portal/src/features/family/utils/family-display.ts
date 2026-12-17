export const FAMILY_MEMBERS_PER_PAGE = 20

/** The kinds of emergency contact a patient may name. */
export const emergencyContactKinds = [
  { value: "primary", label: "Primary contact" },
  { value: "secondary", label: "Secondary contact" },
] as const
