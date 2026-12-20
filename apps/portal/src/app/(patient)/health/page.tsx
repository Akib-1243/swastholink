import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { NavListItem } from "@/components/layout/nav-list"
import type { Metadata } from "next"
import { NavList } from "@/components/layout/nav-list"
import { routes } from "@/config/routes"
import { HealthOverview } from "@/features/patient-profile"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Health" }

const groups: readonly { title: string; links: readonly NavListItem[] }[] = [
  {
    title: "Your story",
    links: [
      {
        label: "Overview",
        href: routes.health.overview,
        icon: "activity",
        description: "Your health at a glance",
      },
      {
        label: "Timeline",
        href: routes.health.timeline,
        icon: "history",
        description: "Every visit and result in order",
      },
      {
        label: "Health graph",
        href: routes.health.graph,
        icon: "network",
        description: "How your records connect",
      },
      {
        label: "Health passport",
        href: routes.health.passport,
        icon: "shield",
        description: "The summary you carry everywhere",
      },
    ],
  },
  {
    title: "Medicines and tests",
    links: [
      {
        label: "Prescriptions",
        href: routes.health.prescriptions,
        icon: "pill",
        description: "What your doctors prescribed",
      },
      {
        label: "Medications",
        href: routes.health.medications,
        icon: "package",
        description: "Help and reminders for medicines",
      },
      {
        label: "Lab reports",
        href: routes.health.labReports,
        icon: "flask",
        description: "Results and their values",
      },
      {
        label: "Diagnostic orders",
        href: routes.health.diagnostics,
        icon: "microscope",
        description: "Tests that were ordered for you",
      },
      {
        label: "Imaging",
        href: routes.health.imaging,
        icon: "scan",
        description: "X-ray, ultrasound and scans",
      },
      {
        label: "Vitals",
        href: routes.health.vitals,
        icon: "thermometer",
        description: "Blood pressure, pulse and more",
      },
    ],
  },
  {
    title: "Conditions and care",
    links: [
      {
        label: "Allergies",
        href: routes.health.allergies,
        icon: "alert",
        description: "What to avoid",
      },
      {
        label: "Diagnoses",
        href: routes.health.diagnoses,
        icon: "stethoscope",
        description: "What your doctors found",
      },
      {
        label: "Conditions",
        href: routes.health.conditions,
        icon: "heart",
        description: "Long-term health problems",
      },
      {
        label: "Procedures",
        href: routes.health.procedures,
        icon: "clipboard",
        description: "Operations and treatments",
      },
      {
        label: "Immunizations",
        href: routes.health.immunizations,
        icon: "check",
        description: "Vaccines you have had",
      },
      {
        label: "Care plans",
        href: routes.health.carePlans,
        icon: "layers",
        description: "Goals agreed with your doctor",
      },
    ],
  },
  {
    title: "Records and files",
    links: [
      {
        label: "Medical records",
        href: routes.health.records,
        icon: "folder",
        description: "Every record, newest first",
      },
      {
        label: "Medical history",
        href: routes.health.medicalHistory,
        icon: "book",
        description: "Past illness and family history",
      },
      {
        label: "Clinical documents",
        href: routes.health.documents,
        icon: "file",
        description: "Letters and summaries from care",
      },
    ],
  },
]

export default async function HealthPage() {
  await requireAuth(routes.health.index)
  return (
    <Container size="xl" padding="none" className="space-y-8">
      <PageHeader
        title="Health"
        description="Everything your care team has recorded, in one place."
      />
      <HealthOverview />
      {groups.map((group) => (
        <section key={group.title} className="space-y-3">
          <h2 className="text-lg font-semibold">{group.title}</h2>
          <NavList label={group.title} links={group.links} />
        </section>
      ))}
    </Container>
  )
}
