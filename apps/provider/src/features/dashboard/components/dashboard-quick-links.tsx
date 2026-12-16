import { SectionLinks } from "@/components/layout/section-links"
import { routes } from "@/config/routes"

export function QuickLinks({ workspaceId }: { readonly workspaceId: string }) {
  const { patients, appointments, clinical, documents, analytics } =
    routes.workspaceScoped

  return (
    <section className="space-y-3">
      <h2 className="font-medium">Quick links</h2>
      <SectionLinks
        label="Quick links"
        links={[
          {
            label: "Patients",
            description: "Open the patient directory",
            icon: "users",
            href: patients.directory(workspaceId),
          },
          {
            label: "Appointments",
            description: "Manage your schedule",
            icon: "calendar",
            href: appointments.calendar(workspaceId),
          },
          {
            label: "Clinical records",
            description: "Review clinical encounters",
            icon: "stethoscope",
            href: clinical.encounters(workspaceId),
          },
          {
            label: "Documents",
            description: "Open your documents",
            icon: "file-text",
            href: documents(workspaceId),
          },
          {
            label: "Analytics",
            description: "Review practice activity",
            icon: "chart",
            href: analytics(workspaceId),
          },
        ]}
      />
    </section>
  )
}
