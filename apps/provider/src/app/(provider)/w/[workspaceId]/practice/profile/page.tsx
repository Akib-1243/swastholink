import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import {
  OrganizationDetailsForm,
  PracticeProfileForm,
  ProfessionalDetailsForm,
} from "@/features/practice"

export const metadata: Metadata = { title: "Practice profile" }

export default function PracticeProfilePage() {
  return (
    <>
      <PageHeader
        title="Practice profile"
        description="How your practice and you appear to patients."
      />
      <div className="space-y-6">
        <PracticeProfileForm />
        <OrganizationDetailsForm />
        <ProfessionalDetailsForm />
      </div>
    </>
  )
}
