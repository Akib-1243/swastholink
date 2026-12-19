import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"

export function QuickLinks({ workspaceId }: { readonly workspaceId: string }) {
  const { patients, appointments, clinical, documents, analytics } =
    routes.workspaceScoped

  return (
    <section className="space-y-4">
      <h2 className="text-xl font-semibold tracking-tight">Quick links</h2>
      <NavList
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
