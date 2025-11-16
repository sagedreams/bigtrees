# Big Trees Trail Guide - Architecture Plan

## Overview
Building a React PWA frontend with shadcn/ui that consumes data from WordPress REST API backend.

## Data Structure Analysis

The `bigtrees_data.json` contains:
- **Park Information** (single object)
- **Trails** (array of 6 trails)
- **Interpretive Stops** (array of 26 stops)
- **Map Legend** (structured legend data)
- **Facilities** (array of facilities)
- **Guide Metadata** (publication info)

## WordPress Backend Architecture

### Option 1: Custom Post Types (Recommended)
Create custom post types for each data entity:

#### Custom Post Types Needed:
1. **Park** (`park`) - Single post
2. **Trail** (`trail`) - 6 posts
3. **Interpretive Stop** (`interpretive_stop`) - 26 posts
4. **Facility** (`facility`) - Multiple posts

#### WordPress Plugins Required:
- **Advanced Custom Fields (ACF)** or **Meta Box** - For custom fields
- **Custom Post Type UI** or custom code - For CPT registration
- **ACF to REST API** or **WP REST API Controller** - Expose ACF fields to REST API
- **JWT Authentication** (optional) - If you need authentication

### Option 2: WordPress as Headless CMS
Use WordPress purely as a content API:
- Store all data as custom post types
- Use ACF for complex nested data
- Expose via REST API
- No frontend rendering in WordPress

### Data Mapping Strategy

#### Park Information
- **Post Type**: `park` (single post)
- **Fields**: 
  - Name (title)
  - Grove (text)
  - Welcome Note (textarea)
  - Contact Info (group/repeater)
  - Accessibility Notes (repeater)

#### Trails
- **Post Type**: `trail`
- **Fields**:
  - Name (title)
  - Type (select)
  - Distance (number)
  - Estimated Time (repeater)
  - Difficulty (select)
  - Description (textarea)
  - Notable Features (repeater)
  - Wayfinding (group)
  - Visitor Guidelines (repeater)
  - Elevation Change (number, optional)
  - Safety Notes (repeater, optional)

#### Interpretive Stops
- **Post Type**: `interpretive_stop`
- **Fields**:
  - Stop Number (number)
  - Title (title)
  - Primary Trail (relationship to trail post)
  - Key Features (repeater)
  - Historical Notes (group)
  - Ecology Notes (group)
  - Measurements (group, optional)
  - Management Notes (group, optional)
  - Visitor Guidelines (repeater, optional)

#### Facilities
- **Post Type**: `facility`
- **Fields**:
  - Name (title)
  - Type (select)
  - Area (text)
  - Services (repeater)
  - Contact Info (group, optional)
  - Notes (repeater)

### REST API Endpoints Structure

```
/wp-json/wp/v2/park          # Get park information
/wp-json/wp/v2/trail         # Get all trails
/wp-json/wp/v2/trail/{id}    # Get single trail
/wp-json/wp/v2/interpretive_stop  # Get all stops
/wp-json/wp/v2/interpretive_stop/{id}  # Get single stop
/wp-json/wp/v2/facility      # Get all facilities
/wp-json/wp/v2/facility/{id} # Get single facility
```

### Custom REST API Endpoints (Optional)

For better data structure, create custom endpoints:
```
/wp-json/bigtrees/v1/park-data     # Complete park data
/wp-json/bigtrees/v1/trails        # All trails with relationships
/wp-json/bigtrees/v1/stops         # All stops with relationships
/wp-json/bigtrees/v1/trail/{id}/stops  # Stops for specific trail
```

## React PWA Frontend Architecture

### Tech Stack
- **React 18+** with TypeScript
- **Vite** - Build tool (better for PWA than CRA)
- **shadcn/ui** - UI component library
- **TanStack Query (React Query)** - Data fetching & caching
- **React Router** - Navigation
- **Workbox** - PWA service worker
- **Tailwind CSS** - Styling (comes with shadcn/ui)

### Project Structure
```
bigtrees-frontend/
├── public/
│   ├── manifest.json
│   ├── icons/
│   └── service-worker.js
├── src/
│   ├── components/
│   │   ├── ui/          # shadcn/ui components
│   │   ├── layout/
│   │   ├── trails/
│   │   ├── stops/
│   │   └── facilities/
│   ├── pages/
│   │   ├── Home.tsx
│   │   ├── TrailList.tsx
│   │   ├── TrailDetail.tsx
│   │   ├── StopDetail.tsx
│   │   └── Facilities.tsx
│   ├── hooks/
│   │   ├── useTrails.ts
│   │   ├── useStops.ts
│   │   └── useParkData.ts
│   ├── lib/
│   │   ├── api.ts       # WordPress REST API client
│   │   ├── utils.ts
│   │   └── constants.ts
│   ├── types/
│   │   └── index.ts     # TypeScript types
│   ├── App.tsx
│   └── main.tsx
├── package.json
├── vite.config.ts
└── tsconfig.json
```

### Key Features

#### 1. Data Fetching
- Use React Query for all API calls
- Implement caching and offline support
- Error handling and retry logic

#### 2. PWA Features
- Offline access to trail data
- Install prompt
- Background sync (optional)
- Push notifications (optional)

#### 3. UI Components (shadcn/ui)
- Card components for trails/stops
- Dialog/Sheet for details
- Tabs for organizing content
- Badge for difficulty/type
- Accordion for expandable content
- Map component (integrate with Leaflet or Mapbox)

#### 4. Pages/Routes
- `/` - Home/Overview
- `/trails` - Trail list
- `/trails/:id` - Trail detail with stops
- `/stops/:id` - Stop detail
- `/facilities` - Facilities list
- `/map` - Interactive map view

## Implementation Steps

### Phase 1: WordPress Setup
1. Install WordPress
2. Install required plugins (ACF, CPT UI, etc.)
3. Create custom post types
4. Set up ACF fields
5. Import data from JSON
6. Configure REST API
7. Test endpoints

### Phase 2: Data Import
1. Create import script (PHP or Node.js)
2. Map JSON structure to WordPress posts
3. Import all data
3. Verify relationships
4. Test REST API responses

### Phase 3: React PWA Setup
1. Initialize Vite + React + TypeScript project
2. Install shadcn/ui
3. Set up React Router
4. Set up TanStack Query
5. Create API client
6. Set up PWA configuration

### Phase 4: Frontend Development
1. Create TypeScript types from JSON
2. Build layout components
3. Build trail pages
4. Build stop pages
5. Build facilities page
6. Add offline support
7. Add map integration

### Phase 5: Polish & Deploy
1. Add loading states
2. Error handling
3. Performance optimization
4. PWA testing
5. Deploy frontend (Vercel/Netlify)
6. Deploy WordPress (hosting provider)

## WordPress Import Script Strategy

### Option A: PHP Script (WordPress Plugin)
- Create custom plugin
- Read JSON file
- Create posts programmatically
- Set ACF fields
- Run via WP-CLI or admin page

### Option B: Node.js Script
- Use `wpapi` npm package
- Read JSON file
- Create posts via REST API
- Set custom fields via ACF REST API

### Option C: WP-CLI Import
- Convert JSON to WordPress XML
- Use WP-CLI import command

## Recommended Approach

**For WordPress:**
- Use Custom Post Types with ACF
- Use ACF to REST API plugin
- Create custom REST endpoints for complex queries
- Use WordPress multisite if managing multiple parks

**For React PWA:**
- Vite + React + TypeScript
- shadcn/ui for components
- TanStack Query for data
- React Router for navigation
- Workbox for PWA

## Next Steps

1. **Set up WordPress environment**
2. **Create data import script**
3. **Initialize React PWA project**
4. **Build API client**
5. **Create first pages**

Would you like me to:
- Create the WordPress import script?
- Set up the React PWA project structure?
- Create TypeScript types from the JSON?
- Build specific components?

