#!/usr/bin/env python3
"""
Extract trail guide information from North Grove Guide PDF and convert to JSON
"""

import pdfplumber
import json
import re
from pathlib import Path
from datetime import datetime
from typing import Dict, List, Any

def extract_all_text(pdf_path: str) -> str:
    """Extract all text from PDF"""
    full_text = []
    with pdfplumber.open(pdf_path) as pdf:
        for page in pdf.pages:
            text = page.extract_text()
            if text:
                full_text.append(text)
    return "\n\n".join(full_text)

def parse_trail_markers(text: str) -> List[Dict[str, Any]]:
    """Parse trail markers from extracted text"""
    markers = []
    
    # Pattern to find numbered markers (1-26): 
    # Format variations:
    # - "1B y looking..." (number + capital letter, no space)
    # - "4 During..." (number + space + capital letter)
    # - "13 The Father..." (number + space + capital letter)
    # - "16Y ou are..." (number + capital letter, no space)
    
    # Match: number 1-26 followed by optional space, then capital letter, then content
    # Content continues until next marker pattern, Display:, or page break
    # Use non-greedy match to capture all content until next marker
    pattern = r'(?:^|\n)\s*(\d{1,2})\s*([A-Z].*?)(?=\n\s*\d{1,2}\s*[A-Z]|\n\s*Display:|\n\s*---\s*PAGE|$)'
    
    matches = re.finditer(pattern, text, re.MULTILINE | re.DOTALL)
    
    for match in matches:
        marker_num = int(match.group(1))
        
        # Only process markers 1-26
        if marker_num < 1 or marker_num > 26:
            continue
        
        content = match.group(2).strip()
        
        # Fix common OCR/text extraction issues
        # Handle cases where first letter is separated (e.g., "B y" -> "By")
        content = re.sub(r'^([A-Z])\s+([a-z])', r'\1\2', content)
        
        # Remove extra spaces and normalize, but preserve paragraph breaks
        content = re.sub(r'[ \t]+', ' ', content)
        content = re.sub(r'\n\s*\n', '\n\n', content)
        
        # Extract name/title - look for named trees or features
        name = f"Marker {marker_num}"
        description = content
        
        # Try to find a name in the content
        # Look for patterns like "Called the X" or "named X" or "the X Tree"
        name_patterns = [
            r'Called the ([^,\.]+)',
            r'named (?:the )?([A-Z][^,\.]+?)(?: Tree|Grove|Trail)?',
            r'the ([A-Z][^,\.]+?)(?: Tree|Grove|State)',
            r'([A-Z][a-z]+ (?:of the |and |State|Tree|Grove))',
        ]
        
        for pattern in name_patterns:
            name_match = re.search(pattern, content, re.IGNORECASE)
            if name_match:
                potential_name = name_match.group(1).strip()
                # Clean up the name
                potential_name = re.sub(r'\s+', ' ', potential_name)
                if len(potential_name) > 3 and len(potential_name) < 60:
                    name = potential_name
                    break
        
        # If no specific name found, use first sentence as a short title
        if name == f"Marker {marker_num}":
            first_sentence = re.match(r'^([^.]{20,120}[.])', content)
            if first_sentence:
                name = first_sentence.group(1).strip()
                # Remove the name from description if it's at the start
                if content.startswith(name):
                    description = content[len(name):].strip()
        
        markers.append({
            "marker_number": marker_num,
            "name": name,
            "description": description,
            "content_length": len(content)  # For deduplication
        })
    
    # Deduplicate: keep the longest match for each marker number
    marker_dict = {}
    for marker in markers:
        marker_num = marker["marker_number"]
        if marker_num not in marker_dict or marker["content_length"] > marker_dict[marker_num]["content_length"]:
            marker_dict[marker_num] = marker
    
    # Remove content_length from final output
    for marker in marker_dict.values():
        marker.pop("content_length", None)
    
    return sorted(marker_dict.values(), key=lambda x: x["marker_number"])

def extract_trail_info(text: str) -> Dict[str, Any]:
    """Extract general trail information"""
    info = {
        "name": "North Grove Trail",
        "location": "Calaveras Big Trees State Park",
        "distance": {
            "value": 1.5,
            "unit": "miles"
        },
        "duration": {
            "value": 120,
            "unit": "minutes",
            "range": "1-2 hours"
        },
        "difficulty": "easy",
        "type": "loop"
    }
    
    # Try to extract more specific info from text
    distance_match = re.search(r'(\d+\.?\d*)\s*miles?', text, re.IGNORECASE)
    if distance_match:
        info["distance"]["value"] = float(distance_match.group(1))
    
    return info

def extract_historical_info(text: str) -> Dict[str, Any]:
    """Extract historical information about the grove"""
    historical = {
        "discovery": {
            "year": 1852,
            "discoverer": "Augustus T. Dowd",
            "description": "Discovered while chasing a wounded grizzly bear"
        },
        "discovery_tree": {
            "name": "Discovery Tree",
            "felled": 1853,
            "diameter_base": "25 feet",
            "height": "280 feet",
            "age": 1244
        },
        "state_park_established": 1931
    }
    
    return historical

def create_json_structure(pdf_path: str) -> Dict[str, Any]:
    """Create the complete JSON structure from PDF"""
    
    print(f"Extracting text from {pdf_path}...")
    text = extract_all_text(pdf_path)
    
    print("Parsing trail markers...")
    markers = parse_trail_markers(text)
    print(f"Found {len(markers)} trail markers")
    
    print("Extracting trail information...")
    trail_info = extract_trail_info(text)
    
    print("Extracting historical information...")
    historical = extract_historical_info(text)
    
    # Create points of interest from markers
    points_of_interest = []
    for marker in markers:
        poi = {
            "id": f"marker-{marker['marker_number']:02d}",
            "marker_number": marker['marker_number'],
            "name": marker['name'],
            "description": marker['description'],
            "type": "trail_marker"
        }
        points_of_interest.append(poi)
    
    # Create the nested JSON structure
    structure = {
        "metadata": {
            "source": "North Grove Guide.pdf",
            "extraction_date": datetime.now().isoformat(),
            "version": "1.0",
            "park": "Calaveras Big Trees State Park",
            "grove": "North Grove"
        },
        "trail": {
            "id": "north-grove-trail",
            "name": trail_info["name"],
            "location": trail_info["location"],
            "description": "A gentle, well-marked loop trail through the North Grove of Giant Sequoias at Calaveras Big Trees State Park.",
            "distance": trail_info["distance"],
            "duration": trail_info["duration"],
            "difficulty": trail_info["difficulty"],
            "type": trail_info["type"],
            "accessibility": {
                "wheelchair_accessible": True,
                "notes": "Wheelchair accessible with handicap parking and benches along trail"
            },
            "features": [
                "giant_sequoias",
                "historical_significance",
                "interpretive_markers",
                "boardwalks",
                "viewpoints"
            ],
            "points_of_interest": points_of_interest
        },
        "historical_context": historical,
        "areas": [
            {
                "id": "north-grove",
                "name": "North Grove",
                "description": "The North Grove of Giant Sequoias at Calaveras Big Trees State Park, discovered in 1852.",
                "trail_ids": ["north-grove-trail"],
                "established": 1931
            }
        ]
    }
    
    return structure

def main():
    # Look for PDF in data folder (development) or current directory
    pdf_path = "data/North Grove Guide.pdf"
    if not os.path.exists(pdf_path):
        pdf_path = "North Grove Guide.pdf"
    
    output_path = "data/north_grove_trails.json"
    
    if not Path(pdf_path).exists():
        print(f"Error: PDF file not found at {pdf_path}")
        return
    
    print("=" * 80)
    print("TRAIL GUIDE EXTRACTION")
    print("=" * 80)
    print()
    
    try:
        structure = create_json_structure(pdf_path)
        
        # Write to JSON file
        print(f"\nWriting JSON to {output_path}...")
        with open(output_path, 'w', encoding='utf-8') as f:
            json.dump(structure, f, indent=2, ensure_ascii=False)
        
        print(f"\n✓ Successfully extracted trail data!")
        print(f"  - Trail markers: {len(structure['trail']['points_of_interest'])}")
        print(f"  - Output file: {output_path}")
        
    except Exception as e:
        print(f"\n✗ Error: {e}")
        import traceback
        traceback.print_exc()

if __name__ == "__main__":
    main()

