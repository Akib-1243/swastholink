import { Button, buttonVariants } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import Link from "next/link"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { routes } from "@/config/routes"

export function OrganizationProfileForm({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  return (
    <form className="space-y-6">
      <SectionCard title="General information">
        <div className="grid gap-5 sm:grid-cols-2">
          <FormField id="organization-name" label="Organization name">
            <Input
              id="organization-name"
              name="name"
              autoComplete="organization"
            />
          </FormField>
          <FormField id="organization-type" label="Organization type">
            <NativeSelect id="organization-type" name="type">
              <NativeSelectOption value="">Select</NativeSelectOption>
              <NativeSelectOption value="clinic">Clinic</NativeSelectOption>
              <NativeSelectOption value="hospital">Hospital</NativeSelectOption>
              <NativeSelectOption value="diagnostic">
                Diagnostic center
              </NativeSelectOption>
              <NativeSelectOption value="healthcare">
                Healthcare organization
              </NativeSelectOption>
              <NativeSelectOption value="other">Other</NativeSelectOption>
            </NativeSelect>
          </FormField>
          <FormField id="organization-email" label="Contact email">
            <Input id="organization-email" name="email" type="email" />
          </FormField>
          <FormField id="organization-phone" label="Contact phone">
            <Input
              id="organization-phone"
              name="phone"
              type="tel"
              placeholder="+880"
            />
          </FormField>
          <FormField id="organization-website" label="Website">
            <Input
              id="organization-website"
              name="website"
              type="url"
              placeholder="https://"
            />
          </FormField>
        </div>
      </SectionCard>
      <SectionCard title="Address">
        <div className="grid gap-5 sm:grid-cols-2">
          <FormField
            id="organization-street"
            label="Street address"
            className="sm:col-span-2"
          >
            <Input id="organization-street" name="street" />
          </FormField>
          <FormField id="organization-city" label="City">
            <Input id="organization-city" name="city" />
          </FormField>
          <FormField id="organization-country" label="Country">
            <Input id="organization-country" name="country" />
          </FormField>
        </div>
      </SectionCard>
      <div className="flex gap-2">
        <Button type="submit" disabled>
          Save profile
        </Button>
        <Link
          href={routes.workspaceScoped.workspace.index(workspaceId)}
          className={buttonVariants({ variant: "ghost" })}
        >
          Cancel
        </Link>
      </div>
    </form>
  )
}
