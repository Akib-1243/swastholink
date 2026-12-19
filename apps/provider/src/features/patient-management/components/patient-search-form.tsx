import { Button } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { icons } from "@swastholink/ui/icons"
import { FormField } from "@/components/shared/form-field"

const SearchIcon = icons.search

export function PatientSearchForm() {
  return (
    <Card className="rounded-3xl">
      <CardHeader>
        <CardTitle>
          <h2>Find a patient</h2>
        </CardTitle>
        <CardDescription>
          Search covers only the records available to your workspace.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <form
          role="search"
          className="grid items-end gap-4 lg:grid-cols-[12rem_1fr_auto]"
        >
          <FormField id="patient-search-by" label="Search by">
            <NativeSelect id="patient-search-by" name="identifier">
              <NativeSelectOption>All identifiers</NativeSelectOption>
              <NativeSelectOption>Patient name</NativeSelectOption>
              <NativeSelectOption>Patient ID</NativeSelectOption>
              <NativeSelectOption>Email address</NativeSelectOption>
              <NativeSelectOption>Phone number</NativeSelectOption>
            </NativeSelect>
          </FormField>
          <FormField id="patient-search-text" label="Search text">
            <Input id="patient-search-text" type="search" name="text" />
          </FormField>
          <Button type="submit" disabled className="sm:justify-self-start">
            <SearchIcon aria-hidden="true" />
            Search
          </Button>
        </form>
      </CardContent>
    </Card>
  )
}
