import { Input } from "@swastholink/ui/components/input"
import { FilterSelect } from "@/components/shared/filter-select"

export function PatientFilters() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Input
        type="search"
        name="patient"
        aria-label="Search patients"
        placeholder="Search patients"
        className="sm:max-w-sm sm:min-w-48 sm:flex-1"
      />
      <FilterSelect
        label="Record status"
        name="status"
        options={["All patients", "Active", "Inactive"]}
      />
    </div>
  )
}
