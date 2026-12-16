import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import { Textarea } from "@swastholink/ui/components/textarea"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"

export function PracticeProfileForm() {
  return (
    <form>
      <SectionCard title="Basic information">
        <div className="grid gap-5 sm:grid-cols-2">
          <FormField id="practice-name" label="Practice name">
            <Input id="practice-name" name="name" />
          </FormField>
          <FormField id="practice-email" label="Contact email">
            <Input id="practice-email" name="email" type="email" />
          </FormField>
          <FormField id="practice-phone" label="Phone number">
            <Input
              id="practice-phone"
              name="phone"
              type="tel"
              placeholder="+880"
            />
          </FormField>
          <FormField id="practice-website" label="Website">
            <Input
              id="practice-website"
              name="website"
              type="url"
              placeholder="https://"
            />
          </FormField>
          <FormField
            id="practice-address"
            label="Practice address"
            className="sm:col-span-2"
          >
            <Textarea id="practice-address" name="address" rows={3} />
          </FormField>
          <FormField
            id="practice-about"
            label="About the practice"
            className="sm:col-span-2"
          >
            <Textarea id="practice-about" name="about" rows={4} />
          </FormField>
        </div>
        <Button type="submit" disabled className="self-start">
          Save profile
        </Button>
      </SectionCard>
    </form>
  )
}
