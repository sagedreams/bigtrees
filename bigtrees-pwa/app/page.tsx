import Link from "next/link";
import { getPark, getTrails, getAllTrailsWithStops } from "@/lib/data";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { TreePine, MapPin, Clock, TrendingUp } from "lucide-react";

export default async function Home() {
  const park = await getPark();
  const trails = await getTrails();
  const mainTrail = trails.find(t => t.name === "North Grove Trail");
  const trailsWithStops = await getAllTrailsWithStops();
  const northGroveTrail = trailsWithStops.find(t => t.name === "North Grove Trail");

  return (
    <div className="container mx-auto px-4 py-8">
      {/* Hero Section */}
      <div className="mb-12 text-center">
        <div className="flex justify-center mb-4">
          <TreePine className="h-16 w-16 text-green-700" />
        </div>
        <h1 className="text-4xl font-bold mb-4">{park.name}</h1>
        <p className="text-xl text-muted-foreground mb-2">{park.grove}</p>
        <p className="text-lg max-w-2xl mx-auto">{park.welcome_note}</p>
      </div>

      {/* Park Contact */}
      <Card className="mb-8">
        <CardHeader>
          <CardTitle>Contact Information</CardTitle>
        </CardHeader>
        <CardContent>
          <p className="text-sm text-muted-foreground">
            <strong>Ranger Station:</strong> {park.contact.ranger_station_phone}
          </p>
          <p className="text-sm text-muted-foreground mt-2">
            <strong>TTY Relay:</strong> {park.contact.tty_relay}
          </p>
        </CardContent>
      </Card>

      {/* Main Trail Highlight */}
      {mainTrail && (
        <Card className="mb-8 border-green-200 bg-green-50/50">
          <CardHeader>
            <div className="flex items-center justify-between">
              <CardTitle className="text-2xl">{mainTrail.name}</CardTitle>
              <Badge variant="secondary">{mainTrail.difficulty || "N/A"}</Badge>
            </div>
            <CardDescription>{mainTrail.description}</CardDescription>
          </CardHeader>
          <CardContent>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
              {mainTrail.distance_miles && (
                <div className="flex items-center space-x-2">
                  <MapPin className="h-5 w-5 text-muted-foreground" />
                  <span className="text-sm">
                    <strong>{mainTrail.distance_miles}</strong> miles
                  </span>
                </div>
              )}
              {mainTrail.estimated_time_hours && (
                <div className="flex items-center space-x-2">
                  <Clock className="h-5 w-5 text-muted-foreground" />
                  <span className="text-sm">
                    <strong>{mainTrail.estimated_time_hours[0]}-{mainTrail.estimated_time_hours[1]}</strong> hours
                  </span>
                </div>
              )}
              {mainTrail.type && (
                <div className="flex items-center space-x-2">
                  <TrendingUp className="h-5 w-5 text-muted-foreground" />
                  <span className="text-sm capitalize">{mainTrail.type}</span>
                </div>
              )}
            </div>
            {northGroveTrail && northGroveTrail.stops.length > 0 && (
              <p className="text-sm text-muted-foreground mb-4">
                <strong>{northGroveTrail.stops.length} interpretive stops</strong> along the trail
              </p>
            )}
            <div className="flex gap-2">
              <Button asChild>
                <Link href={`/trails/${encodeURIComponent(mainTrail.name)}`}>
                  View Trail Details
                </Link>
              </Button>
              {northGroveTrail && northGroveTrail.stops.length > 0 && (
                <Button variant="outline" asChild>
                  <Link href={`/trails/${encodeURIComponent(mainTrail.name)}#stops`}>
                    View All Stops
                  </Link>
                </Button>
              )}
            </div>
          </CardContent>
        </Card>
      )}

      {/* All Trails */}
      <div className="mb-8">
        <h2 className="text-2xl font-bold mb-4">All Trails</h2>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          {trails.map((trail) => (
            <Card key={trail.name} className="hover:shadow-lg transition-shadow">
              <CardHeader>
                <div className="flex items-center justify-between">
                  <CardTitle className="text-lg">{trail.name}</CardTitle>
                  {trail.difficulty && (
                    <Badge variant="outline">{trail.difficulty}</Badge>
                  )}
                </div>
                <CardDescription className="line-clamp-2">
                  {trail.description}
                </CardDescription>
              </CardHeader>
              <CardContent>
                <div className="flex flex-wrap gap-2 mb-4">
                  {trail.distance_miles && (
                    <Badge variant="secondary">
                      {trail.distance_miles} mi
                    </Badge>
                  )}
                  {trail.type && (
                    <Badge variant="secondary" className="capitalize">
                      {trail.type}
                    </Badge>
                  )}
                </div>
                <Button asChild variant="outline" className="w-full">
                  <Link href={`/trails/${encodeURIComponent(trail.name)}`}>
                    View Trail
                  </Link>
                </Button>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>

      {/* Quick Links */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <Card>
          <CardHeader>
            <CardTitle>Interpretive Stops</CardTitle>
            <CardDescription>
              Explore {northGroveTrail?.stops.length || 0} numbered stops along the North Grove Trail
            </CardDescription>
          </CardHeader>
          <CardContent>
            <Button asChild className="w-full">
              <Link href={`/trails/${encodeURIComponent("North Grove Trail")}#stops`}>
                Browse All Stops
              </Link>
            </Button>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Facilities</CardTitle>
            <CardDescription>
              Visitor center, restrooms, campground, and more
            </CardDescription>
          </CardHeader>
          <CardContent>
            <Button asChild variant="outline" className="w-full">
              <Link href="/facilities">
                View Facilities
              </Link>
            </Button>
          </CardContent>
        </Card>
      </div>

      {/* Accessibility */}
      {park.accessibility_notes.length > 0 && (
        <Card className="mt-8">
          <CardHeader>
            <CardTitle>Accessibility Information</CardTitle>
          </CardHeader>
          <CardContent>
            <ul className="list-disc list-inside space-y-2 text-sm text-muted-foreground">
              {park.accessibility_notes.map((note, index) => (
                <li key={index}>{note}</li>
              ))}
            </ul>
          </CardContent>
        </Card>
      )}
    </div>
  );
}
