# Big Trees Trail Guide PWA

A Progressive Web App (PWA) for exploring the Calaveras Big Trees State Park North Grove Trail. Built with Next.js, TypeScript, and shadcn/ui.

## Features

- 📱 **Progressive Web App** - Installable and works offline
- 🗺️ **Trail Information** - Browse all trails with detailed information
- 🏛️ **Interpretive Stops** - Explore 26 numbered stops along the North Grove Trail
- 🏢 **Facilities** - View visitor center, campground, and other amenities
- 🎨 **Modern UI** - Built with shadcn/ui components and Tailwind CSS
- 📊 **Type-Safe** - Full TypeScript support

## Tech Stack

- **Next.js 16** - React framework with App Router
- **TypeScript** - Type safety
- **shadcn/ui** - Beautiful UI components
- **Tailwind CSS** - Styling
- **next-pwa** - PWA support

## Getting Started

### Prerequisites

- Node.js 18+ 
- npm or yarn

### Installation

1. Install dependencies:
```bash
npm install
```

2. Run the development server:
```bash
npm run dev
```

3. Open [http://localhost:3000](http://localhost:3000) in your browser

### Build for Production

```bash
npm run build
npm start
```

## Project Structure

```
bigtrees-pwa/
├── app/                    # Next.js App Router pages
│   ├── page.tsx           # Home page
│   ├── trails/            # Trail pages
│   ├── stops/             # Interpretive stop pages
│   └── facilities/        # Facilities page
├── components/            # React components
│   └── ui/               # shadcn/ui components
├── lib/                  # Utilities
│   └── data.ts           # Data loading functions
├── types/                # TypeScript types
├── data/                 # JSON data file
└── public/              # Static assets
    └── manifest.json    # PWA manifest
```

## Data Source

The app uses data from `data/bigtrees_data.json` which contains:
- Park information
- 6 trails
- 26 interpretive stops
- Facilities information
- Map legend data

## PWA Features

The app is configured as a Progressive Web App with:
- Installable on mobile and desktop
- Offline support (via service worker)
- App manifest for home screen installation

### Adding Icons

To complete the PWA setup, add icon files to `public/`:
- `icon-192.png` (192x192 pixels)
- `icon-512.png` (512x512 pixels)

You can generate these from a single high-resolution image using tools like:
- [PWA Asset Generator](https://github.com/onderceylan/pwa-asset-generator)
- [RealFaviconGenerator](https://realfavicongenerator.net/)

## Development

### Adding New Pages

Pages are created in the `app/` directory using Next.js App Router:
- `app/page.tsx` - Home page
- `app/trails/page.tsx` - Trails list
- `app/trails/[name]/page.tsx` - Individual trail page
- `app/stops/[number]/page.tsx` - Individual stop page
- `app/facilities/page.tsx` - Facilities list

### Adding Components

Components are in the `components/` directory. Use shadcn/ui components from `components/ui/`.

To add new shadcn/ui components:
```bash
npx shadcn@latest add [component-name]
```

### Data Loading

Data is loaded from the JSON file using functions in `lib/data.ts`. These functions are async and can be used in Server Components.

Example:
```typescript
import { getTrails } from '@/lib/data';

export default async function TrailsPage() {
  const trails = await getTrails();
  // ...
}
```

## Future Enhancements

- [ ] Interactive map view
- [ ] Offline data caching
- [ ] Search functionality
- [ ] Favorites/bookmarks
- [ ] Share functionality
- [ ] Dark mode toggle
- [ ] Integration with WordPress REST API (when backend is ready)

## License

This project is part of the Big Trees CMS project.
