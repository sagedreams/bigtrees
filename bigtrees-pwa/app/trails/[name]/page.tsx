import { notFound } from "next/navigation";
import Link from "next/link";
import { getTrailByName, getStopsByTrail, getTrails } from "@/lib/data";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { Separator } from "@/components/ui/separator";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs";
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from "@/components/ui/accordion";
import { MapPin, Clock, TrendingUp, AlertTriangle, Info } from "lucide-react";

interface TrailPageProps {
  params: Promise<{ name: string }>;
}

// Generate static params for all trails at build time
export async function generateStaticParams() {
  const trails = await getTrails();
  return trails.map((trail) => ({
    name: encodeURIComponent(trail.name),
  }));
}

export default async function TrailPage({ params }: TrailPageProps) {
  const { name } = await params;
  const decodedName = decodeURIComponent(name);
  const trail = await getTrailByName(decodedName);
  const stops = await getStopsByTrail(decodedName);

  if (!trail) {
    notFound();
  }

  return (
    <div className="container mx-auto px-4 py-8">
      {/* Header */}
      <div className="mb-8">
        <Link
          href="/trails"
          className="text-sm text-muted-foreground hover:text-foreground mb-4 inline-block"
        >
          ← Back to All Trails
        </Link>
        <div className="flex items-center justify-between mb-4">
          <h1 className="text-4xl font-bold">{trail.name}</h1>
          {trail.difficulty && (
            <Badge
              variant={
                trail.difficulty === "easy"
                  ? "default"
                  : trail.difficulty === "moderate"
                  ? "secondary"
                  : "destructive"
              }
              className="text-lg px-4 py-2"
            >
              {trail.difficulty}
            </Badge>
          )}
        </div>
        <p className="text-lg text-muted-foreground">{trail.description}</p>
      </div>

      {/* Quick Stats */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        {trail.distance_miles && (
          <Card>
            <CardContent className="pt-6">
              <div className="flex items-center space-x-2">
                <MapPin className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-2xl font-bold">{trail.distance_miles}</p>
                  <p className="text-xs text-muted-foreground">Miles</p>
                </div>
              </div>
            </CardContent>
          </Card>
        )}
        {trail.estimated_time_hours && (
          <Card>
            <CardContent className="pt-6">
              <div className="flex items-center space-x-2">
                <Clock className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-2xl font-bold">
                    {trail.estimated_time_hours[0]}-{trail.estimated_time_hours[1]}
                  </p>
                  <p className="text-xs text-muted-foreground">Hours</p>
                </div>
              </div>
            </CardContent>
          </Card>
        )}
        {trail.type && (
          <Card>
            <CardContent className="pt-6">
              <div className="flex items-center space-x-2">
                <TrendingUp className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-2xl font-bold capitalize">{trail.type}</p>
                  <p className="text-xs text-muted-foreground">Type</p>
                </div>
              </div>
            </CardContent>
          </Card>
        )}
        {stops.length > 0 && (
          <Card>
            <CardContent className="pt-6">
              <div className="flex items-center space-x-2">
                <Info className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-2xl font-bold">{stops.length}</p>
                  <p className="text-xs text-muted-foreground">Stops</p>
                </div>
              </div>
            </CardContent>
          </Card>
        )}
      </div>

      {/* Tabs */}
      <Tabs defaultValue="overview" className="w-full">
        <TabsList className="grid w-full grid-cols-3">
          <TabsTrigger value="overview">Overview</TabsTrigger>
          <TabsTrigger value="stops">Interpretive Stops ({stops.length})</TabsTrigger>
          <TabsTrigger value="guidelines">Guidelines</TabsTrigger>
        </TabsList>

        <TabsContent value="overview" className="space-y-6">
          {/* Notable Features */}
          {trail.notable_features && trail.notable_features.length > 0 && (
            <Card>
              <CardHeader>
                <CardTitle>Notable Features</CardTitle>
              </CardHeader>
              <CardContent>
                <ul className="list-disc list-inside space-y-2">
                  {trail.notable_features.map((feature, index) => (
                    <li key={index}>{feature}</li>
                  ))}
                </ul>
              </CardContent>
            </Card>
          )}

          {/* Wayfinding */}
          {trail.wayfinding && (
            <Card>
              <CardHeader>
                <CardTitle>Wayfinding</CardTitle>
              </CardHeader>
              <CardContent className="space-y-4">
                {trail.wayfinding.trail_markers && (
                  <div>
                    <p className="font-medium mb-2">Trail Markers:</p>
                    <p className="text-sm text-muted-foreground">
                      {trail.wayfinding.trail_markers}
                    </p>
                  </div>
                )}
                {trail.wayfinding.start_area && (
                  <div>
                    <p className="font-medium mb-2">Start Area:</p>
                    <p className="text-sm text-muted-foreground">
                      {trail.wayfinding.start_area}
                    </p>
                  </div>
                )}
                {trail.wayfinding.connections && trail.wayfinding.connections.length > 0 && (
                  <div>
                    <p className="font-medium mb-2">Connections:</p>
                    <ul className="list-disc list-inside text-sm text-muted-foreground">
                      {trail.wayfinding.connections.map((conn, index) => (
                        <li key={index}>{conn}</li>
                      ))}
                    </ul>
                  </div>
                )}
                {trail.wayfinding.junctions && trail.wayfinding.junctions.length > 0 && (
                  <div>
                    <p className="font-medium mb-2">Junctions:</p>
                    <ul className="list-disc list-inside text-sm text-muted-foreground">
                      {trail.wayfinding.junctions.map((junction, index) => (
                        <li key={index}>{junction}</li>
                      ))}
                    </ul>
                  </div>
                )}
                {trail.wayfinding.rejoins && (
                  <div>
                    <p className="font-medium mb-2">Rejoins:</p>
                    <p className="text-sm text-muted-foreground">
                      {trail.wayfinding.rejoins}
                    </p>
                  </div>
                )}
                {trail.wayfinding.notes && trail.wayfinding.notes.length > 0 && (
                  <div>
                    <p className="font-medium mb-2">Notes:</p>
                    <ul className="list-disc list-inside text-sm text-muted-foreground">
                      {trail.wayfinding.notes.map((note, index) => (
                        <li key={index}>{note}</li>
                      ))}
                    </ul>
                  </div>
                )}
              </CardContent>
            </Card>
          )}

          {/* Elevation & Safety */}
          {(trail.elevation_change_feet || trail.safety_notes) && (
            <Card>
              <CardHeader>
                <CardTitle>Trail Information</CardTitle>
              </CardHeader>
              <CardContent className="space-y-4">
                {trail.elevation_change_feet && (
                  <div>
                    <p className="font-medium mb-2">Elevation Change:</p>
                    <p className="text-sm text-muted-foreground">
                      {trail.elevation_change_feet} feet
                    </p>
                  </div>
                )}
                {trail.safety_notes && trail.safety_notes.length > 0 && (
                  <div>
                    <div className="flex items-center space-x-2 mb-2">
                      <AlertTriangle className="h-5 w-5 text-amber-500" />
                      <p className="font-medium">Safety Notes:</p>
                    </div>
                    <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                      {trail.safety_notes.map((note, index) => (
                        <li key={index}>{note}</li>
                      ))}
                    </ul>
                  </div>
                )}
              </CardContent>
            </Card>
          )}
        </TabsContent>

        <TabsContent value="stops" className="space-y-4">
          {stops.length === 0 ? (
            <Card>
              <CardContent className="pt-6">
                <p className="text-center text-muted-foreground">
                  No interpretive stops available for this trail.
                </p>
              </CardContent>
            </Card>
          ) : (
            <div id="stops" className="space-y-4">
              {stops.map((stop) => (
                <Card key={stop.stop_number} className="hover:shadow-md transition-shadow">
                  <CardHeader>
                    <div className="flex items-center justify-between">
                      <CardTitle className="text-xl">
                        Stop {stop.stop_number}: {stop.title}
                      </CardTitle>
                      <Badge variant="outline">#{stop.stop_number}</Badge>
                    </div>
                  </CardHeader>
                  <CardContent>
                    {stop.key_features && stop.key_features.length > 0 && (
                      <div className="mb-4">
                        <p className="font-medium mb-2">Key Features:</p>
                        <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                          {stop.key_features.map((feature, index) => (
                            <li key={index}>{feature}</li>
                          ))}
                        </ul>
                      </div>
                    )}
                    <Button asChild variant="outline" className="w-full">
                      <Link href={`/stops/${stop.stop_number}`}>
                        View Full Details
                      </Link>
                    </Button>
                  </CardContent>
                </Card>
              ))}
            </div>
          )}
        </TabsContent>

        <TabsContent value="guidelines" className="space-y-4">
          {trail.visitor_guidelines && trail.visitor_guidelines.length > 0 ? (
            <Card>
              <CardHeader>
                <CardTitle>Visitor Guidelines</CardTitle>
              </CardHeader>
              <CardContent>
                <ul className="list-disc list-inside space-y-2">
                  {trail.visitor_guidelines.map((guideline, index) => (
                    <li key={index} className="text-sm">{guideline}</li>
                  ))}
                </ul>
              </CardContent>
            </Card>
          ) : (
            <Card>
              <CardContent className="pt-6">
                <p className="text-center text-muted-foreground">
                  No specific guidelines available for this trail.
                </p>
              </CardContent>
            </Card>
          )}
        </TabsContent>
      </Tabs>
    </div>
  );
}
