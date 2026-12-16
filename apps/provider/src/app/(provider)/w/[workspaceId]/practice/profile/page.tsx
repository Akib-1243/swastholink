import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { PracticeProfileForm } from "@/features/practice"

export const metadata: Metadata = { title: "Practice profile" }

export default function PracticeProfilePage() {
  return (
    <>
      <PageHeader
        title="Practice profile"
        description="How your practice is identified."
      />
      <PracticeProfileForm />
    </>
  )
}
