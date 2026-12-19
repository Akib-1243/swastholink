import { accountTypes } from "../utils/enrollment-options"
import { AccountTypeCard } from "./account-type-card"

/** The two ways to join as someone who gives care: as a person or as an organization. */
export function ProviderTypeSelection() {
  const providerTypes = accountTypes.filter((type) => type.title !== "Patient")
  return (
    <div className="grid gap-4 md:grid-cols-2">
      {providerTypes.map((accountType) => (
        <AccountTypeCard key={accountType.href} accountType={accountType} />
      ))}
    </div>
  )
}
