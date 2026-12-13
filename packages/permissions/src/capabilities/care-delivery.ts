export const careDeliveryCapabilities = [
  "care-delivery:appointments.read",
  "care-delivery:appointments.manage",
  "care-delivery:scheduling.manage",
  "care-delivery:consultations.manage",
] as const

export type CareDeliveryCapability = (typeof careDeliveryCapabilities)[number]
