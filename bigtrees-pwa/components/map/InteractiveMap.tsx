'use client';

import { useState } from 'react';
import Image from 'next/image';
import { StopMarker } from './StopMarker';
import { StopPopup } from './StopPopup';
import { getAllStopCoordinates } from '@/lib/map-coordinates';
import type { InterpretiveStop } from '@/types';

interface InteractiveMapProps {
  stops: InterpretiveStop[];
}

export function InteractiveMap({ stops }: InteractiveMapProps) {
  const [selectedStop, setSelectedStop] = useState<InterpretiveStop | null>(null);
  const [isPopupOpen, setIsPopupOpen] = useState(false);
  const coordinates = getAllStopCoordinates();

  const handleStopClick = (stopNumber: number) => {
    const stop = stops.find(s => s.stop_number === stopNumber);
    if (stop) {
      setSelectedStop(stop);
      setIsPopupOpen(true);
    }
  };

  const handleClosePopup = () => {
    setIsPopupOpen(false);
    setSelectedStop(null);
  };

  return (
    <div className="w-full">
      <div className="relative w-full bg-gray-100 rounded-lg overflow-hidden shadow-lg">
        {/* Map Image Container - Rotated -90 degrees */}
        {/* The container maintains aspect ratio, image is rotated inside */}
        <div className="relative w-full" style={{ paddingBottom: '75%' }}> {/* 4:3 aspect ratio for rotated image */}
          <div
            className="absolute inset-0 flex items-center justify-center"
            style={{
              transform: 'rotate(-90deg)',
              transformOrigin: 'center center',
              width: '133.33%', // Swap width/height for rotation
              height: '75%',
              left: '-16.67%', // Center the rotated image
              top: '12.5%',
            }}
          >
            <div className="relative w-full h-full">
              <Image
                src="/north-grove-map.png"
                alt="North Grove Trail Map"
                fill
                className="object-contain"
                priority
              />
            </div>
          </div>

          {/* Clickable Stop Markers Overlay - coordinates need to be adjusted for rotation */}
          <div className="absolute inset-0 z-10">
            {coordinates.map((coord) => {
              const stop = stops.find(s => s.stop_number === coord.stop_number);
              if (!stop) return null;

              // Adjust coordinates for -90 degree rotation
              // When rotating -90deg: (x, y) -> (100-y, x)
              const rotatedCoord = {
                stop_number: coord.stop_number,
                x: 100 - coord.y,
                y: coord.x,
              };

              return (
                <StopMarker
                  key={coord.stop_number}
                  coordinate={rotatedCoord}
                  onClick={handleStopClick}
                  isActive={selectedStop?.stop_number === coord.stop_number}
                />
              );
            })}
          </div>
        </div>
      </div>

      {/* Stop Popup */}
      <StopPopup
        stop={selectedStop}
        isOpen={isPopupOpen}
        onClose={handleClosePopup}
      />
    </div>
  );
}
