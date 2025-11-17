'use client';

import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import type { StopCoordinate } from '@/lib/map-coordinates';

interface StopMarkerProps {
  coordinate: StopCoordinate;
  onClick: (stopNumber: number) => void;
  isActive?: boolean;
}

export function StopMarker({ coordinate, onClick, isActive }: StopMarkerProps) {
  return (
    <button
      onClick={() => onClick(coordinate.stop_number)}
      className={`absolute transform -translate-x-1/2 -translate-y-1/2 transition-all duration-200 ${
        isActive ? 'z-50 scale-125' : 'z-10 hover:z-20 hover:scale-110'
      }`}
      style={{
        left: `${coordinate.x}%`,
        top: `${coordinate.y}%`,
      }}
      aria-label={`Stop ${coordinate.stop_number}`}
    >
      <div
        className={`w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold text-sm shadow-lg ${
          isActive
            ? 'bg-green-600 border-green-800 text-white'
            : 'bg-white border-green-600 text-green-700 hover:bg-green-50'
        }`}
      >
        {coordinate.stop_number}
      </div>
    </button>
  );
}

