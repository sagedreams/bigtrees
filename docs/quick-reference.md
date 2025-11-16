# Quick Reference - Big Trees Trail Guide Project

## Architecture Summary

**Backend:** WordPress REST API  
**Frontend:** React PWA with shadcn/ui  
**Data Source:** `bigtrees_data.json`

## WordPress Setup Checklist

- [ ] Install WordPress
- [ ] Install Advanced Custom Fields (ACF)
- [ ] Install ACF to REST API plugin
- [ ] Install Custom Post Type UI (or code custom CPTs)
- [ ] Register Custom Post Types:
  - `park` (single post)
  - `trail` (6 posts)
  - `interpretive_stop` (26 posts)
  - `facility` (multiple posts)
- [ ] Create ACF field groups for each post type
- [ ] Run import script (`wordpress-import.php`)
- [ ] Test REST API endpoints
- [ ] Configure CORS if needed

## React PWA Setup Checklist

- [ ] Initialize Vite + React + TypeScript project
- [ ] Install dependencies (React Router, TanStack Query, etc.)
- [ ] Set up shadcn/ui
- [ ] Configure PWA with vite-plugin-pwa
- [ ] Create API client (`src/lib/api.ts`)
- [ ] Create React Query hooks
- [ ] Build layout components
- [ ] Build trail pages
- [ ] Build stop pages
- [ ] Add offline support
- [ ] Test PWA features

## Key Files Created

1. **`architecture-plan.md`** - Complete architecture documentation
2. **`types.ts`** - TypeScript types for all data structures
3. **`wordpress-import.php`** - PHP script to import JSON into WordPress
4. **`react-setup-guide.md`** - Step-by-step React PWA setup

## WordPress REST API Endpoints

```
GET /wp-json/wp/v2/park
GET /wp-json/wp/v2/trail
GET /wp-json/wp/v2/trail/{id}
GET /wp-json/wp/v2/interpretive_stop
GET /wp-json/wp/v2/interpretive_stop/{id}
GET /wp-json/wp/v2/facility
GET /wp-json/wp/v2/facility/{id}
```

## Data Structure

- **Park**: 1 record
- **Trails**: 6 records
- **Interpretive Stops**: 26 records
- **Facilities**: ~6 records
- **Map Legend**: Metadata (can be stored as options)

## Next Steps

1. **Set up WordPress environment**
   - Local development (Local by Flywheel, MAMP, etc.)
   - Or use existing WordPress site

2. **Import data**
   - Copy `bigtrees_data.json` to WordPress theme/plugin directory
   - Run `wordpress-import.php` via WP-CLI or admin page

3. **Initialize React project**
   - Follow `react-setup-guide.md`
   - Copy `types.ts` to React project

4. **Build frontend**
   - Start with API client
   - Build components incrementally
   - Test with real WordPress data

## Common Issues & Solutions

### WordPress REST API not showing custom fields
- Install "ACF to REST API" plugin
- Or use `rest_api_init` hook to add fields manually

### CORS errors
- Install "CORS Headers" plugin
- Or configure in `.htaccess` or server config

### PWA not working offline
- Check service worker registration
- Verify cache strategies in Workbox
- Test in Chrome DevTools > Application > Service Workers

## Useful Resources

- [WordPress REST API Handbook](https://developer.wordpress.org/rest-api/)
- [ACF to REST API](https://wordpress.org/plugins/acf-to-rest-api/)
- [shadcn/ui Documentation](https://ui.shadcn.com/)
- [TanStack Query Docs](https://tanstack.com/query/latest)
- [Vite PWA Plugin](https://vite-pwa-org.netlify.app/)

## Questions to Consider

1. **WordPress Hosting**: Where will WordPress be hosted?
2. **Frontend Hosting**: Vercel, Netlify, or self-hosted?
3. **Authentication**: Will you need user authentication?
4. **Maps**: Which map provider? (Leaflet, Mapbox, Google Maps)
5. **Offline Strategy**: How much data to cache?
6. **Updates**: How to handle content updates?

