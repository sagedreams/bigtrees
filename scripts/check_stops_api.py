#!/usr/bin/env python3
import json
import sys
import urllib.request

# Check both the standard endpoint and a direct post meta check
url = "https://staging3.bigtrees.org/wp-json/wp/v2/interpretive_stop?per_page=26"
response = urllib.request.urlopen(url)
data = json.loads(response.read())

# Also try to get one stop with all meta fields
if len(data) > 0:
    first_id = data[0]['id']
    meta_url = f"https://staging3.bigtrees.org/wp-json/wp/v2/interpretive_stop/{first_id}"
    try:
        meta_response = urllib.request.urlopen(meta_url)
        meta_data = json.loads(meta_response.read())
        print("=== Single Stop with Full Response ===")
        print(f"Stop ID: {first_id}")
        print(f"Title: {meta_data.get('title', {}).get('rendered', 'N/A')}")
        print(f"ACF object: {meta_data.get('acf', 'NOT FOUND')}")
        print()
    except Exception as e:
        print(f"Could not fetch single stop: {e}\n")

print(f"Checking {len(data)} stops:\n")

# Debug: Check first stop structure
if len(data) > 0:
    print("=== First Stop Debug ===")
    first_stop = data[0]
    print(f"Keys in first stop: {list(first_stop.keys())}")
    print(f"Has 'acf' key: {'acf' in first_stop}")
    if 'acf' in first_stop:
        print(f"ACF type: {type(first_stop['acf'])}")
        print(f"ACF value: {first_stop['acf']}")
    print()

# Find a stop with historical_notes
stop_with_historical = None
for s in data:
    acf = s.get('acf', {})
    if isinstance(acf, dict) and acf.get('historical_notes'):
        stop_with_historical = s
        break

if stop_with_historical:
    acf = stop_with_historical.get('acf', {})
    title = stop_with_historical.get('title', {})
    if isinstance(title, dict):
        title = title.get('rendered', 'N/A')
    else:
        title = str(title)
    
    print(f"=== Example Stop with Historical Notes ===")
    print(f"Stop #{acf.get('stop_number')}: {title}")
    print(f"\nAll ACF fields ({len(acf)} total):")
    for key, value in sorted(acf.items()):
        if isinstance(value, str) and value.startswith('{'):
            print(f"  {key}: (JSON string, {len(value)} chars)")
            try:
                parsed = json.loads(value)
                print(f"    Parsed keys: {list(parsed.keys())}")
            except:
                print(f"    (Could not parse as JSON)")
        elif isinstance(value, list):
            print(f"  {key}: (array, {len(value)} items)")
            if len(value) > 0 and isinstance(value[0], str):
                print(f"    First item: {value[0][:60]}")
        elif value is None:
            print(f"  {key}: (null)")
        else:
            val_str = str(value)
            if len(val_str) > 60:
                val_str = val_str[:60] + "..."
            print(f"  {key}: {val_str}")
    print()

print(f"\n=== Summary of All Stops ===")
all_fields = set()
for stop in data:
    acf = stop.get('acf', {})
    if isinstance(acf, dict):
        all_fields.update(acf.keys())

print(f"All unique fields found across all stops: {sorted(all_fields)}\n")

for i, stop in enumerate(data[:10], 1):  # Show first 10
    acf = stop.get('acf', {})
    if not isinstance(acf, dict):
        acf = {}
    
    stop_num = acf.get('stop_number', 'N/A')
    title = stop.get('title', {})
    if isinstance(title, dict):
        title = title.get('rendered', 'N/A')
    else:
        title = str(title)
    
    print(f"{i}. Stop #{stop_num}: {title[:50]}")
    print(f"   Fields present: {len(acf)} ({', '.join(sorted(acf.keys()))})")
    print()

print(f"\n=== Field Coverage Analysis ===")
field_coverage = {}
for stop in data:
    acf = stop.get('acf', {})
    if isinstance(acf, dict):
        for field in all_fields:
            if field not in field_coverage:
                field_coverage[field] = 0
            if field in acf and acf[field] is not None and acf[field] != '':
                field_coverage[field] += 1

print(f"Field coverage (how many stops have each field populated):")
for field in sorted(field_coverage.keys()):
    count = field_coverage[field]
    percentage = (count / len(data)) * 100
    print(f"  {field}: {count}/{len(data)} ({percentage:.1f}%)")

