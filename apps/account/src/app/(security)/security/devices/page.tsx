import type { Metadata } from "next"
import { DeviceSettings } from "@/features/sessions"

export const metadata: Metadata = { title: "Devices" }

export default function SecurityDevicesPage() {
  return <DeviceSettings />
}
