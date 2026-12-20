import type { HealthcareOrganizationType } from "@swastholink/contracts"

/** One line under each organization type on the organizations page. */
export const organizationTypeDescriptions: Readonly<
  Record<HealthcareOrganizationType, string>
> = {
  hospital: "Emergency care, admission and surgery",
  clinic: "Doctors' practices for outpatient visits",
  diagnostic_center: "Blood tests, scans and X-rays",
  pharmacy: "Medicines, with delivery from some",
  telehealth: "Video visits with doctors from home",
}
