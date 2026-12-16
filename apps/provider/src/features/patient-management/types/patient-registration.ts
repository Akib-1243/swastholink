export interface PatientRegistrationValues {
  readonly firstName: string
  readonly lastName: string
  readonly birthDate: string
  readonly gender: string
  readonly phone: string
  readonly email: string
  readonly address: string
  readonly emergencyContact: string
  readonly bloodGroup: string
  readonly allergies: string
}

/** What each step of the registration form receives. */
export interface PatientRegistrationStepProps {
  readonly values: PatientRegistrationValues
  readonly onChange: (changes: Partial<PatientRegistrationValues>) => void
}
