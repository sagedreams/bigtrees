import Link from "next/link";
import { getTrails, getAllTrailsWithStops } from "@/lib/data";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { MapPin, Clock, TrendingUp, Users } from "lucide-react";

export default async function TrailsPage() {
  const trails = await getTrails();
  const trailsWithStops = await getAllTrailsWithStops();

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="mb-8">
        <h1 className="text-4xl font-bold mb-4">All Trails</h1>
        <p className="text-lg text-muted-foreground">
          Explore the trails of Calaveras Big Trees State Park
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        {trails.map((trail) => {
          const trailWithStops = trailsWithStops.find(t => t.name === trail.name);
          const stopCount = trailWithStops?.stops.length || 0;

          return (
            <Card key={trail.name} className="hover:shadow-lg transition-shadow">
              <CardHeader>
                <div className="flex items-center justify-between mb-2">
                  <CardTitle className="text-2xl">{trail.name}</CardTitle>
                  {trail.difficulty && (
                    <Badge
                      variant={
                        trail.difficulty === "easy"
                          ? "default"
                          : trail.difficulty === "moderate"
                          ? "secondary"
                          : "destructive"
                      }
                    >
                      {trail.difficulty}
                    </Badge>
                  )}
                </div>
                <CardDescription className="text-base">
                  {trail.description}
                </CardDescription>
              </CardHeader>
              <CardContent>
                <div className="space-y-4">
                  {/* Trail Stats */}
                  <div className="grid grid-cols-2 gap-4">
                    {trail.distance_miles && (
                      <div className="flex items-center space-x-2">
                        <MapPin className="h-5 w-5 text-muted-foreground" />
                        <div>
                          <p className="text-sm font-medium">{trail.distance_miles} miles</p>
                          <p className="text-xs text-muted-foreground">Distance</p>
                        </div>
                      </div>
                    )}
                    {trail.estimated_time_hours && (
                      <div className="flex items-center space-x-2">
                        <Clock className="h-5 w-5 text-muted-foreground" />
                        <div>
                          <p className="text-sm font-medium">
                            {trail.estimated_time_hours[0]}-{trail.estimated_time_hours[1]} hrs
                          </p>
                          <p className="text-xs text-muted-foreground">Duration</p>
                        </div>
                      </div>
                    )}
                    {trail.type && (
                      <div className="flex items-center space-x-2">
                        <TrendingUp className="h-5 w-5 text-muted-foreground" />
                        <div>
                          <p className="text-sm font-medium capitalize">{trail.type}</p>
                          <p className="text-xs text-muted-foreground">Type</p>
                        </div>
                      </div>
                    )}
                    {stopCount > 0 && (
                      <div className="flex items-center space-x-2">
                        <Users className="h-5 w-5 text-muted-foreground" />
                        <div>
                          <p className="text-sm font-medium">{stopCount} stops</p>
                          <p className="text-xs text-muted-foreground">Interpretive</p>
                        </div>
                      </div>
                    )}
                  </div>

                  {/* Notable Features */}
                  {trail.notable_features && trail.notable_features.length > 0 && (
                    <div>
                      <p className="text-sm font-medium mb-2">Notable Features:</p>
                      <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                        {trail.notable_features.slice(0, 3).map((feature, index) => (
                          <li key={index}>{feature}</li>
                        ))}
                        {trail.notable_features.length > 3 && (
                          <li className="text-xs italic">
                            +{trail.notable_features.length - 3} more
                          </li>
                        )}
                      </ul>
                    </div>
                  )}

                  {/* Actions */}
                  <div className="flex gap-2 pt-2">
                    <Button asChild className="flex-1">
                      <Link href={`/trails/${encodeURIComponent(trail.name)}`}>
                        View Details
                      </Link>
                    </Button>
                    {stopCount > 0 && (
                      <Button variant="outline" asChild>
                        <Link href={`/trails/${encodeURIComponent(trail.name)}#stops`}>
                          Stops ({stopCount})
                        </Link>
                      </Button>
                    )}
                  </div>
                </div>
              </CardContent>
            </Card>
          );
        })}
      </div>
    </div>
  );
}

