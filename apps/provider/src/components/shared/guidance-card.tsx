import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

/** Short points to check before acting on a record. */
export function GuidanceCard({
  title,
  points,
}: {
  readonly title: string
  readonly points: readonly {
    readonly title: string
    readonly description: string
  }[]
}) {
  return (
    <Card className="ui-feedback transition duration-300 motion-reduce:transition-none hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10 rounded-3xl">
      <CardHeader>
        <CardTitle>
          <h2>{title}</h2>
        </CardTitle>
      </CardHeader>
      <CardContent>
        <ul className="space-y-4">
          {points.map((point) => (
            <li key={point.title}>
              <p className="font-medium">{point.title}</p>
              <p className="text-muted-foreground">{point.description}</p>
            </li>
          ))}
        </ul>
      </CardContent>
    </Card>
  )
}
