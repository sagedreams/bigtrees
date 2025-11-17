import { notFound } from "next/navigation";
import Link from "next/link";
import { getStopByNumber, getTrailByName, getStops } from "@/lib/data";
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
import { ArrowLeft, MapPin } from "lucide-react";

interface StopPageProps {
  params: Promise<{ number: string }>;
}

// Generate static params for all stops at build time
export async function generateStaticParams() {
  const stops = await getStops();
  return stops.map((stop) => ({
    number: stop.stop_number.toString(),
  }));
}

export default async function StopPage({ params }: StopPageProps) {
  const { number } = await params;
  const stopNumber = parseInt(number, 10);
  const stop = await getStopByNumber(stopNumber);
  const trail = stop ? await getTrailByName(stop.primary_trail) : null;

  if (!stop) {
    notFound();
  }

  return (
    <div className="container mx-auto px-4 py-8">
      {/* Header */}
      <div className="mb-8">
        <Link
          href={trail ? `/trails/${encodeURIComponent(trail.name)}#stops` : "/trails"}
          className="flex items-center space-x-2 text-sm text-muted-foreground hover:text-foreground mb-4"
        >
          <ArrowLeft className="h-4 w-4" />
          <span>Back to {trail ? trail.name : "Trails"}</span>
        </Link>
        <div className="flex items-center justify-between mb-4">
          <div>
            <Badge variant="outline" className="mb-2">
              Stop #{stop.stop_number}
            </Badge>
            <h1 className="text-4xl font-bold">{stop.title}</h1>
          </div>
        </div>
        {trail && (
          <div className="flex items-center space-x-2 text-muted-foreground">
            <MapPin className="h-4 w-4" />
            <span>On {trail.name}</span>
          </div>
        )}
      </div>

      {/* Key Features */}
      {stop.key_features && stop.key_features.length > 0 && (
        <Card className="mb-6">
          <CardHeader>
            <CardTitle>Key Features</CardTitle>
          </CardHeader>
          <CardContent>
            <ul className="list-disc list-inside space-y-2">
              {stop.key_features.map((feature, index) => (
                <li key={index}>{feature}</li>
              ))}
            </ul>
          </CardContent>
        </Card>
      )}

      {/* Tabs */}
      <Tabs defaultValue="overview" className="w-full">
        <TabsList className="grid w-full grid-cols-3">
          <TabsTrigger value="overview">Overview</TabsTrigger>
          <TabsTrigger value="history">History</TabsTrigger>
          <TabsTrigger value="ecology">Ecology</TabsTrigger>
        </TabsList>

        <TabsContent value="overview" className="space-y-6">
          {/* Measurements */}
          {stop.measurements && Object.keys(stop.measurements).length > 0 && (
            <Card>
              <CardHeader>
                <CardTitle>Measurements</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="grid grid-cols-2 gap-4">
                  {Object.entries(stop.measurements).map(([key, value]) => (
                    <div key={key}>
                      <p className="text-sm font-medium capitalize">
                        {key.replace(/_/g, " ")}:
                      </p>
                      <p className="text-lg">{String(value)}</p>
                    </div>
                  ))}
                </div>
              </CardContent>
            </Card>
          )}

          {/* Management Notes */}
          {stop.management_notes && Object.keys(stop.management_notes).length > 0 && (
            <Card>
              <CardHeader>
                <CardTitle>Management Notes</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="space-y-4">
                  {Object.entries(stop.management_notes).map(([key, value]) => (
                    <div key={key}>
                      <p className="font-medium mb-2 capitalize">
                        {key.replace(/_/g, " ")}:
                      </p>
                      {Array.isArray(value) ? (
                        <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                          {value.map((item, index) => (
                            <li key={index}>{String(item)}</li>
                          ))}
                        </ul>
                      ) : typeof value === "object" ? (
                        <div className="text-sm text-muted-foreground">
                          {JSON.stringify(value, null, 2)}
                        </div>
                      ) : (
                        <p className="text-sm text-muted-foreground">{String(value)}</p>
                      )}
                    </div>
                  ))}
                </div>
              </CardContent>
            </Card>
          )}

          {/* Visitor Guidelines */}
          {stop.visitor_guidelines && stop.visitor_guidelines.length > 0 && (
            <Card>
              <CardHeader>
                <CardTitle>Visitor Guidelines</CardTitle>
              </CardHeader>
              <CardContent>
                <ul className="list-disc list-inside space-y-2">
                  {stop.visitor_guidelines.map((guideline, index) => (
                    <li key={index} className="text-sm">{guideline}</li>
                  ))}
                </ul>
              </CardContent>
            </Card>
          )}
        </TabsContent>

        <TabsContent value="history" className="space-y-6">
          {stop.historical_notes ? (
            <Card>
              <CardHeader>
                <CardTitle>Historical Notes</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="space-y-4">
                  {Object.entries(stop.historical_notes).map(([key, value]) => {
                    if (key === "dimensions" && typeof value === "object") {
                      return (
                        <div key={key}>
                          <p className="font-medium mb-2 capitalize">Dimensions:</p>
                          <div className="grid grid-cols-2 gap-4">
                            {Object.entries(value as Record<string, any>).map(
                              ([dimKey, dimValue]) => (
                                <div key={dimKey}>
                                  <p className="text-sm font-medium capitalize">
                                    {dimKey.replace(/_/g, " ")}:
                                  </p>
                                  <p className="text-lg">{String(dimValue)}</p>
                                </div>
                              )
                            )}
                          </div>
                        </div>
                      );
                    }
                    if (Array.isArray(value)) {
                      return (
                        <div key={key}>
                          <p className="font-medium mb-2 capitalize">
                            {key.replace(/_/g, " ")}:
                          </p>
                          <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                            {value.map((item, index) => (
                              <li key={index}>{String(item)}</li>
                            ))}
                          </ul>
                        </div>
                      );
                    }
                    return (
                      <div key={key}>
                        <p className="font-medium mb-2 capitalize">
                          {key.replace(/_/g, " ")}:
                        </p>
                        <p className="text-sm text-muted-foreground">{String(value)}</p>
                      </div>
                    );
                  })}
                </div>
              </CardContent>
            </Card>
          ) : (
            <Card>
              <CardContent className="pt-6">
                <p className="text-center text-muted-foreground">
                  No historical notes available for this stop.
                </p>
              </CardContent>
            </Card>
          )}
        </TabsContent>

        <TabsContent value="ecology" className="space-y-6">
          {stop.ecology_notes ? (
            <Card>
              <CardHeader>
                <CardTitle>Ecology Notes</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="space-y-4">
                  {Object.entries(stop.ecology_notes).map(([key, value]) => {
                    if (Array.isArray(value)) {
                      return (
                        <div key={key}>
                          <p className="font-medium mb-2 capitalize">
                            {key.replace(/_/g, " ")}:
                          </p>
                          <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                            {value.map((item, index) => (
                              <li key={index}>{String(item)}</li>
                            ))}
                          </ul>
                        </div>
                      );
                    }
                    if (typeof value === "object" && value !== null) {
                      return (
                        <Accordion type="single" collapsible key={key} className="w-full">
                          <AccordionItem value={key}>
                            <AccordionTrigger className="capitalize">
                              {key.replace(/_/g, " ")}
                            </AccordionTrigger>
                            <AccordionContent>
                              <div className="space-y-2 text-sm text-muted-foreground">
                                {Object.entries(value as Record<string, any>).map(
                                  ([subKey, subValue]) => (
                                    <div key={subKey}>
                                      <p className="font-medium capitalize">
                                        {subKey.replace(/_/g, " ")}:
                                      </p>
                                      {Array.isArray(subValue) ? (
                                        <ul className="list-disc list-inside ml-4">
                                          {subValue.map((item, index) => (
                                            <li key={index}>{String(item)}</li>
                                          ))}
                                        </ul>
                                      ) : (
                                        <p>{String(subValue)}</p>
                                      )}
                                    </div>
                                  )
                                )}
                              </div>
                            </AccordionContent>
                          </AccordionItem>
                        </Accordion>
                      );
                    }
                    return (
                      <div key={key}>
                        <p className="font-medium mb-2 capitalize">
                          {key.replace(/_/g, " ")}:
                        </p>
                        <p className="text-sm text-muted-foreground">{String(value)}</p>
                      </div>
                    );
                  })}
                </div>
              </CardContent>
            </Card>
          ) : (
            <Card>
              <CardContent className="pt-6">
                <p className="text-center text-muted-foreground">
                  No ecology notes available for this stop.
                </p>
              </CardContent>
            </Card>
          )}
        </TabsContent>
      </Tabs>

      {/* Navigation */}
      <div className="mt-8 flex justify-between">
        {stopNumber > 1 && (
          <Button asChild variant="outline">
            <Link href={`/stops/${stopNumber - 1}`}>
              ← Previous Stop
            </Link>
          </Button>
        )}
        {trail && (
          <Button asChild variant="outline">
            <Link href={`/trails/${encodeURIComponent(trail.name)}#stops`}>
              Back to Trail
            </Link>
          </Button>
        )}
        {stopNumber < 26 && (
          <Button asChild variant="outline">
            <Link href={`/stops/${stopNumber + 1}`}>
              Next Stop →
            </Link>
          </Button>
        )}
      </div>
    </div>
  );
}
