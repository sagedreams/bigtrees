import { getFacilities } from "@/lib/data";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Separator } from "@/components/ui/separator";
import { Phone, MapPin, Info } from "lucide-react";

export default async function FacilitiesPage() {
  const facilities = await getFacilities();

  return (
    <div className="container mx-auto px-4 py-8">
      <div className="mb-8">
        <h1 className="text-4xl font-bold mb-4">Facilities</h1>
        <p className="text-lg text-muted-foreground">
          Visitor services and amenities at Calaveras Big Trees State Park
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        {facilities.map((facility, index) => (
          <Card key={index} className="hover:shadow-lg transition-shadow">
            <CardHeader>
              <div className="flex items-center justify-between">
                <CardTitle className="text-xl">{facility.name}</CardTitle>
                <Badge variant="secondary" className="capitalize">
                  {facility.type.replace(/_/g, " ")}
                </Badge>
              </div>
              {facility.area && (
                <CardDescription className="flex items-center space-x-2">
                  <MapPin className="h-4 w-4" />
                  <span>{facility.area}</span>
                </CardDescription>
              )}
            </CardHeader>
            <CardContent className="space-y-4">
              {facility.description && (
                <p className="text-sm text-muted-foreground">{facility.description}</p>
              )}

              {facility.services && facility.services.length > 0 && (
                <div>
                  <p className="font-medium mb-2 text-sm">Services:</p>
                  <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                    {facility.services.map((service, serviceIndex) => (
                      <li key={serviceIndex}>{service}</li>
                    ))}
                  </ul>
                </div>
              )}

              {facility.contact && (
                <div>
                  <p className="font-medium mb-2 text-sm flex items-center space-x-2">
                    <Phone className="h-4 w-4" />
                    <span>Contact:</span>
                  </p>
                  <div className="text-sm text-muted-foreground space-y-1">
                    {facility.contact.phone && (
                      <p>Phone: {facility.contact.phone}</p>
                    )}
                    {facility.contact.tty_relay && (
                      <p>TTY Relay: {facility.contact.tty_relay}</p>
                    )}
                  </div>
                </div>
              )}

              {facility.notes && facility.notes.length > 0 && (
                <div>
                  <p className="font-medium mb-2 text-sm flex items-center space-x-2">
                    <Info className="h-4 w-4" />
                    <span>Notes:</span>
                  </p>
                  <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                    {facility.notes.map((note, noteIndex) => (
                      <li key={noteIndex}>{note}</li>
                    ))}
                  </ul>
                </div>
              )}

              {facility.accessibility_notes && facility.accessibility_notes.length > 0 && (
                <div>
                  <Separator className="my-4" />
                  <p className="font-medium mb-2 text-sm">Accessibility:</p>
                  <ul className="list-disc list-inside text-sm text-muted-foreground space-y-1">
                    {facility.accessibility_notes.map((note, noteIndex) => (
                      <li key={noteIndex}>{note}</li>
                    ))}
                  </ul>
                </div>
              )}

              {facility.campsite_numbering && (
                <div>
                  <Separator className="my-4" />
                  <p className="font-medium mb-2 text-sm">Campsite Numbering:</p>
                  {facility.campsite_numbering.example_numbers_on_map && (
                    <p className="text-sm text-muted-foreground mb-2">
                      Examples: {facility.campsite_numbering.example_numbers_on_map.join(", ")}
                    </p>
                  )}
                  {facility.campsite_numbering.note && (
                    <p className="text-sm text-muted-foreground">
                      {facility.campsite_numbering.note}
                    </p>
                  )}
                </div>
              )}
            </CardContent>
          </Card>
        ))}
      </div>
    </div>
  );
}

