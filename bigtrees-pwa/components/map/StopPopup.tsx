'use client';

import {
  Drawer,
  DrawerContent,
  DrawerDescription,
  DrawerHeader,
  DrawerTitle,
} from '@/components/ui/drawer';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Separator } from '@/components/ui/separator';
import Link from 'next/link';
import type { InterpretiveStop } from '@/types';
import { ExternalLink } from 'lucide-react';

interface StopPopupProps {
  stop: InterpretiveStop | null;
  isOpen: boolean;
  onClose: () => void;
}

export function StopPopup({ stop, isOpen, onClose }: StopPopupProps) {
  if (!stop) return null;

  return (
    <Drawer open={isOpen} onOpenChange={onClose}>
      <DrawerContent className="max-h-[80vh]">
        <div className="mx-auto w-full max-w-2xl overflow-y-auto">
          <DrawerHeader>
            <div className="flex items-center justify-between">
              <div>
                <Badge variant="outline" className="mb-2">
                  Stop #{stop.stop_number}
                </Badge>
                <DrawerTitle className="text-2xl">{stop.title}</DrawerTitle>
              </div>
            </div>
            <DrawerDescription>
              On {stop.primary_trail}
            </DrawerDescription>
          </DrawerHeader>

          <div className="space-y-4 mt-4 px-4 pb-4">
            {/* Key Features */}
            {stop.key_features && stop.key_features.length > 0 && (
              <div>
                <h3 className="font-semibold mb-2">Key Features</h3>
                <ul className="list-disc list-inside space-y-1 text-sm text-muted-foreground">
                  {stop.key_features.map((feature, index) => (
                    <li key={index}>{feature}</li>
                  ))}
                </ul>
              </div>
            )}

            <Separator />

            {/* Historical Notes Preview */}
            {stop.historical_notes && (
              <div>
                <h3 className="font-semibold mb-2">Historical Notes</h3>
                <div className="text-sm text-muted-foreground space-y-2">
                  {stop.historical_notes.discovery && (
                    <p>{stop.historical_notes.discovery}</p>
                  )}
                  {stop.historical_notes.felling_year && (
                    <p>Felled in {stop.historical_notes.felling_year}</p>
                  )}
                  {stop.historical_notes.dimensions && (
                    <div className="grid grid-cols-2 gap-2 mt-2">
                      {stop.historical_notes.dimensions.diameter_ft_at_base && (
                        <p>Diameter: {stop.historical_notes.dimensions.diameter_ft_at_base} ft</p>
                      )}
                      {stop.historical_notes.dimensions.height_ft && (
                        <p>Height: {stop.historical_notes.dimensions.height_ft} ft</p>
                      )}
                    </div>
                  )}
                </div>
              </div>
            )}

            {/* Ecology Notes Preview */}
            {stop.ecology_notes && Object.keys(stop.ecology_notes).length > 0 && (
              <div>
                <h3 className="font-semibold mb-2">Ecology Notes</h3>
                <p className="text-sm text-muted-foreground">
                  {typeof stop.ecology_notes === 'object' && 'species' in stop.ecology_notes
                    ? String(stop.ecology_notes.species)
                    : 'See full details for more information.'}
                </p>
              </div>
            )}

            <Separator />

            {/* Actions */}
            <div className="flex gap-2 pt-2">
              <Button asChild className="flex-1">
                <Link href={`/stops/${stop.stop_number}`}>
                  View Full Details
                  <ExternalLink className="ml-2 h-4 w-4" />
                </Link>
              </Button>
              <Button variant="outline" onClick={onClose}>
                Close
              </Button>
            </div>
          </div>
        </div>
      </DrawerContent>
    </Drawer>
  );
}
