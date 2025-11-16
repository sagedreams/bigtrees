# React PWA Setup Guide

## Quick Start

### 1. Initialize Project

```bash
# Create Vite + React + TypeScript project
npm create vite@latest bigtrees-frontend -- --template react-ts

cd bigtrees-frontend
npm install
```

### 2. Install Dependencies

```bash
# Core dependencies
npm install react-router-dom @tanstack/react-query axios

# shadcn/ui setup (requires Tailwind)
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p

# Install shadcn/ui
npx shadcn-ui@latest init
```

### 3. Install shadcn/ui Components

```bash
# Essential components for trail guide
npx shadcn-ui@latest add button
npx shadcn-ui@latest add card
npx shadcn-ui@latest add badge
npx shadcn-ui@latest add tabs
npx shadcn-ui@latest add accordion
npx shadcn-ui@latest add dialog
npx shadcn-ui@latest add sheet
npx shadcn-ui@latest add separator
```

### 4. PWA Setup

```bash
# Install PWA plugin
npm install -D vite-plugin-pwa
```

Update `vite.config.ts`:

```typescript
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import { VitePWA } from 'vite-plugin-pwa'

export default defineConfig({
  plugins: [
    react(),
    VitePWA({
      registerType: 'autoUpdate',
      includeAssets: ['favicon.ico', 'apple-touch-icon.png', 'mask-icon.svg'],
      manifest: {
        name: 'Big Trees Trail Guide',
        short_name: 'Big Trees',
        description: 'Interactive guide to Calaveras Big Trees State Park',
        theme_color: '#16a34a',
        icons: [
          {
            src: 'pwa-192x192.png',
            sizes: '192x192',
            type: 'image/png'
          },
          {
            src: 'pwa-512x512.png',
            sizes: '512x512',
            type: 'image/png'
          }
        ]
      }
    })
  ]
})
```

## Project Structure

```
src/
├── lib/
│   ├── api.ts          # WordPress REST API client
│   └── utils.ts
├── hooks/
│   ├── useTrails.ts
│   ├── useStops.ts
│   └── useParkData.ts
├── components/
│   ├── ui/             # shadcn/ui components
│   ├── TrailCard.tsx
│   ├── StopCard.tsx
│   └── MapView.tsx
├── pages/
│   ├── Home.tsx
│   ├── TrailList.tsx
│   ├── TrailDetail.tsx
│   └── StopDetail.tsx
├── types/
│   └── index.ts         # Import from ../types.ts
└── App.tsx
```

## API Client Example

Create `src/lib/api.ts`:

```typescript
import axios from 'axios';
import type { Trail, InterpretiveStop, Facility, Park } from '../../types';

const API_BASE_URL = import.meta.env.VITE_WP_API_URL || 'https://your-wordpress-site.com/wp-json';

const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});

// Park endpoints
export const getParkData = async (): Promise<Park> => {
  const response = await api.get('/wp/v2/park');
  return response.data;
};

// Trail endpoints
export const getTrails = async (): Promise<Trail[]> => {
  const response = await api.get('/wp/v2/trail', {
    params: {
      per_page: 100,
      _embed: true,
    },
  });
  return response.data;
};

export const getTrail = async (id: number): Promise<Trail> => {
  const response = await api.get(`/wp/v2/trail/${id}`, {
    params: {
      _embed: true,
    },
  });
  return response.data;
};

// Interpretive Stop endpoints
export const getStops = async (trailId?: number): Promise<InterpretiveStop[]> => {
  const params: any = {
    per_page: 100,
    _embed: true,
  };
  
  if (trailId) {
    params['trail'] = trailId;
  }
  
  const response = await api.get('/wp/v2/interpretive_stop', { params });
  return response.data;
};

export const getStop = async (id: number): Promise<InterpretiveStop> => {
  const response = await api.get(`/wp/v2/interpretive_stop/${id}`, {
    params: {
      _embed: true,
    },
  });
  return response.data;
};

// Facility endpoints
export const getFacilities = async (): Promise<Facility[]> => {
  const response = await api.get('/wp/v2/facility', {
    params: {
      per_page: 100,
      _embed: true,
    },
  });
  return response.data;
};

export default api;
```

## React Query Hooks Example

Create `src/hooks/useTrails.ts`:

```typescript
import { useQuery } from '@tanstack/react-query';
import { getTrails, getTrail } from '../lib/api';
import type { Trail } from '../../types';

export const useTrails = () => {
  return useQuery({
    queryKey: ['trails'],
    queryFn: getTrails,
    staleTime: 5 * 60 * 1000, // 5 minutes
  });
};

export const useTrail = (id: number) => {
  return useQuery({
    queryKey: ['trail', id],
    queryFn: () => getTrail(id),
    enabled: !!id,
  });
};
```

## Component Example

Create `src/components/TrailCard.tsx`:

```typescript
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Link } from 'react-router-dom';
import type { Trail } from '../../types';

interface TrailCardProps {
  trail: Trail;
}

export function TrailCard({ trail }: TrailCardProps) {
  const difficultyColors = {
    easy: 'bg-green-500',
    moderate: 'bg-yellow-500',
    strenuous: 'bg-red-500',
  };

  return (
    <Card className="hover:shadow-lg transition-shadow">
      <CardHeader>
        <CardTitle className="flex items-center justify-between">
          <span>{trail.name}</span>
          {trail.difficulty && (
            <Badge className={difficultyColors[trail.difficulty] || ''}>
              {trail.difficulty}
            </Badge>
          )}
        </CardTitle>
        <CardDescription>{trail.type}</CardDescription>
      </CardHeader>
      <CardContent>
        <p className="text-sm text-muted-foreground mb-4">{trail.description}</p>
        <div className="flex gap-4 text-sm">
          {trail.distance_miles && (
            <span>📏 {trail.distance_miles} miles</span>
          )}
          {trail.estimated_time_hours && (
            <span>⏱️ {trail.estimated_time_hours.join('-')} hours</span>
          )}
        </div>
        <Link
          to={`/trails/${trail.id}`}
          className="mt-4 inline-block text-primary hover:underline"
        >
          View Details →
        </Link>
      </CardContent>
    </Card>
  );
}
```

## Environment Variables

Create `.env`:

```env
VITE_WP_API_URL=https://your-wordpress-site.com/wp-json
```

## Next Steps

1. Set up routing in `App.tsx`
2. Create page components
3. Add offline support with React Query
4. Integrate map component (Leaflet or Mapbox)
5. Add search/filter functionality
6. Test PWA features

