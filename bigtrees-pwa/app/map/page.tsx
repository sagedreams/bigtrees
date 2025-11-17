import Link from 'next/link';
import { getNorthGroveTrail, getNorthGroveStops } from '@/lib/map-data';
import { InteractiveMap } from '@/components/map/InteractiveMap';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { MapPin, Info } from 'lucide-react';

export default async function MapPage() {
  const trail = await getNorthGroveTrail();
  const stops = await getNorthGroveStops();

  return (
    <div className="container mx-auto px-4 py-8">
      {/* Header */}
      <div className="mb-8">
        <Link
          href="/"
          className="text-sm text-muted-foreground hover:text-foreground mb-4 inline-block"
        >
          ← Back to Home
        </Link>
        <div className="flex items-center justify-between mb-4">
          <div>
            <h1 className="text-4xl font-bold mb-2">Interactive Trail Map</h1>
            <p className="text-lg text-muted-foreground">{trail.name}</p>
          </div>
          <Badge variant="secondary" className="text-lg px-4 py-2">
            {trail.difficulty}
          </Badge>
        </div>
        <p className="text-muted-foreground">{trail.description}</p>
      </div>

      {/* Trail Info Card */}
      <Card className="mb-6">
        <CardHeader>
          <CardTitle className="flex items-center space-x-2">
            <MapPin className="h-5 w-5" />
            <span>Trail Information</span>
          </CardTitle>
        </CardHeader>
        <CardContent>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
            {trail.distance_miles && (
              <div>
                <p className="text-sm text-muted-foreground">Distance</p>
                <p className="text-lg font-semibold">{trail.distance_miles} miles</p>
              </div>
            )}
            {trail.estimated_time_hours && (
              <div>
                <p className="text-sm text-muted-foreground">Duration</p>
                <p className="text-lg font-semibold">
                  {trail.estimated_time_hours[0]}-{trail.estimated_time_hours[1]} hours
                </p>
              </div>
            )}
            <div>
              <p className="text-sm text-muted-foreground">Type</p>
              <p className="text-lg font-semibold capitalize">{trail.type}</p>
            </div>
            <div>
              <p className="text-sm text-muted-foreground">Stops</p>
              <p className="text-lg font-semibold">{stops.length}</p>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Instructions */}
      <Card className="mb-6 bg-blue-50 border-blue-200">
        <CardHeader>
          <CardTitle className="flex items-center space-x-2 text-blue-900">
            <Info className="h-5 w-5" />
            <span>How to Use</span>
          </CardTitle>
        </CardHeader>
        <CardContent>
          <p className="text-sm text-blue-800">
            Click on any numbered marker on the map to view information about that interpretive stop.
            Each stop includes key features, historical notes, and ecology information.
          </p>
        </CardContent>
      </Card>

      {/* Interactive Map */}
      <Card>
        <CardHeader>
          <CardTitle>North Grove Trail Map</CardTitle>
          <CardDescription>
            Click on the numbered markers to learn about each interpretive stop
          </CardDescription>
        </CardHeader>
        <CardContent>
          <InteractiveMap stops={stops} />
        </CardContent>
      </Card>

      {/* Quick Links */}
      <div className="mt-6 flex gap-4">
        <Button asChild variant="outline">
          <Link href={`/trails/${encodeURIComponent(trail.name)}`}>
            View Trail Details
          </Link>
        </Button>
        <Button asChild variant="outline">
          <Link href={`/trails/${encodeURIComponent(trail.name)}#stops`}>
            View All Stops ({stops.length})
          </Link>
        </Button>
      </div>
    </div>
  );
}

