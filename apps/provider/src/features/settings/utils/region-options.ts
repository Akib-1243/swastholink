export const languages = ["English", "বাংলা"] as const

export const timeZones = [
  { value: "Asia/Dhaka", label: "Asia/Dhaka (UTC+06:00)" },
  { value: "Asia/Kolkata", label: "Asia/Kolkata (UTC+05:30)" },
  { value: "UTC", label: "UTC" },
  { value: "Europe/London", label: "Europe/London" },
  { value: "America/New_York", label: "America/New_York" },
] as const

export const dateFormats = [
  { value: "DD MMM YYYY", example: "16 Dec 2026" },
  { value: "MM/DD/YYYY", example: "12/16/2026" },
  { value: "YYYY-MM-DD", example: "2026-12-16" },
] as const
