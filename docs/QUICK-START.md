# Quick Start Checklist - WordPress Headless CMS Setup

Follow these steps in order:

## ✅ Step 1: Install WordPress
- [ ] Set up WordPress (local or hosted)
- [ ] Note your site URL: `_________________`
- [ ] Log into WordPress admin

## ✅ Step 2: Install Plugins
Go to **Plugins > Add New** and install:
- [ ] Advanced Custom Fields (ACF) - Free version
- [ ] ACF to REST API
- [ ] Custom Post Type UI (optional - we're coding CPTs)

Activate all plugins.

## ✅ Step 3: Install Big Trees Plugin
1. [ ] Navigate to `wp-content/plugins/`
2. [ ] Create folder: `bigtrees-cms`
3. [ ] Copy `bigtrees-cms-plugin.php` into that folder
4. [ ] Copy `wordpress-import.php` into that folder
5. [ ] Copy `bigtrees_data.json` into that folder
6. [ ] Go to **Plugins** in WordPress admin
7. [ ] Activate "Big Trees CMS" plugin

You should now see menu items: **Park**, **Trails**, **Interpretive Stops**, **Facilities**

## ✅ Step 4: Set Up ACF Fields

Go to **Custom Fields > Field Groups > Add New**

### Create 4 Field Groups:

#### Field Group 1: Park Information
- [ ] Title: "Park Information"
- [ ] Location: Post Type is equal to Park
- [ ] Add fields:
  - [ ] Grove (Text)
  - [ ] Welcome Note (Textarea)
  - [ ] Ranger Station Phone (Text)
  - [ ] TTY Relay (Text)
  - [ ] Accessibility Notes (Repeater → Note: Textarea)
- [ ] Publish

#### Field Group 2: Trail Details
- [ ] Title: "Trail Details"
- [ ] Location: Post Type is equal to Trail
- [ ] Add fields:
  - [ ] Type (Select: loop, out-and-back, etc.)
  - [ ] Distance Miles (Number)
  - [ ] Estimated Time Hours (Repeater → Hour: Number)
  - [ ] Difficulty (Select: easy, moderate, strenuous)
  - [ ] Notable Features (Repeater → Feature: Text)
  - [ ] Wayfinding (Group with sub-fields)
  - [ ] Visitor Guidelines (Repeater → Guideline: Textarea)
- [ ] Publish

#### Field Group 3: Stop Details
- [ ] Title: "Stop Details"
- [ ] Location: Post Type is equal to Interpretive Stop
- [ ] Add fields:
  - [ ] Stop Number (Number)
  - [ ] Primary Trail (Post Object → Filter by Trail)
  - [ ] Key Features (Repeater → Feature: Text)
  - [ ] Historical Notes (Group or Textarea for JSON)
  - [ ] Ecology Notes (Group or Textarea for JSON)
  - [ ] Visitor Guidelines (Repeater)
- [ ] Publish

#### Field Group 4: Facility Details
- [ ] Title: "Facility Details"
- [ ] Location: Post Type is equal to Facility
- [ ] Add fields:
  - [ ] Type (Select)
  - [ ] Area (Text)
  - [ ] Services (Repeater → Service: Text)
  - [ ] Contact (Group: phone, tty_relay)
  - [ ] Notes (Repeater)
- [ ] Publish

## ✅ Step 5: Enable ACF in REST API
- [ ] Go to **Custom Fields > Settings**
- [ ] For each field group, check "Show in REST API"
- [ ] OR verify "ACF to REST API" plugin is active (it should work automatically)

## ✅ Step 6: Flush Rewrite Rules
- [ ] Go to **Settings > Permalinks**
- [ ] Click "Save Changes" (don't need to change anything)

## ✅ Step 7: Test REST API
Open these URLs in your browser (replace with your site URL):

- [ ] `http://your-site.com/wp-json/wp/v2/park`
- [ ] `http://your-site.com/wp-json/wp/v2/trail`
- [ ] `http://your-site.com/wp-json/wp/v2/interpretive_stop`
- [ ] `http://your-site.com/wp-json/wp/v2/facility`

You should see JSON responses (may be empty arrays).

## ✅ Step 8: Import Data
1. [ ] Go to **Big Trees Import** in WordPress admin sidebar
2. [ ] Verify `bigtrees_data.json` is in plugin folder
3. [ ] Click "Import Data" button
4. [ ] Wait for success message
5. [ ] Verify counts: 1 Park, 6 Trails, 26 Stops, ~6 Facilities

## ✅ Step 9: Verify Import
- [ ] Check **Trails** menu - should see 6 trails
- [ ] Check **Interpretive Stops** menu - should see 26 stops
- [ ] Check **Facilities** menu - should see facilities
- [ ] Test REST API endpoints again - should see data

## ✅ Step 10: Test Custom Endpoints
- [ ] `http://your-site.com/wp-json/bigtrees/v1/park-data`
- [ ] `http://your-site.com/wp-json/bigtrees/v1/trails-with-stops`

## ✅ Step 11: Note Your API Base URL
Your WordPress REST API base URL is:
```
http://your-site.com/wp-json
```

Save this for your React frontend!

---

## Troubleshooting

**No menu items showing?**
- Check plugin is activated
- Check for PHP errors in debug log

**REST API returns 404?**
- Flush rewrite rules (Settings > Permalinks > Save)
- Check `show_in_rest => true` in post type registration

**ACF fields not in REST API?**
- Verify "ACF to REST API" plugin is active
- Check field group settings: "Show in REST API"

**Import fails?**
- Check JSON file is in plugin folder
- Check file permissions
- Enable WordPress debug mode to see errors

---

## Next Steps

Once WordPress is working:
1. ✅ Set up React PWA (see `react-setup-guide.md`)
2. ✅ Connect frontend to WordPress API
3. ✅ Test end-to-end

---

## File Locations

**Plugin folder**: `wp-content/plugins/bigtrees-cms/`
- `bigtrees-cms-plugin.php` (main plugin file)
- `wordpress-import.php` (import script)
- `bigtrees_data.json` (data file)

**WordPress Admin**: `http://your-site.com/wp-admin`
**REST API Base**: `http://your-site.com/wp-json`

