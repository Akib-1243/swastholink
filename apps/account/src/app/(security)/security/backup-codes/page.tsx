import type { Metadata } from "next"
import { BackupCodesSettings } from "@/features/authentication"

export const metadata: Metadata = { title: "Backup codes" }

export default function SecurityBackupCodesPage() {
  return <BackupCodesSettings />
}
