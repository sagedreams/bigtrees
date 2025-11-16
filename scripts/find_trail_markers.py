#!/usr/bin/env python3
"""
Script to find and extract trail marker information from the PDF
"""

import pdfplumber
import re
from pathlib import Path

def find_trail_markers(pdf_path):
    """Find trail markers (numbered points) in the PDF"""
    
    pdf_file = Path(pdf_path)
    if not pdf_file.exists():
        print(f"Error: PDF file not found at {pdf_path}")
        return
    
    print(f"Searching for trail markers in: {pdf_path}\n")
    print("=" * 80)
    
    all_text = []
    
    with pdfplumber.open(pdf_path) as pdf:
        print(f"Total pages: {len(pdf.pages)}\n")
        
        # Extract all text
        for page_num, page in enumerate(pdf.pages, start=1):
            text = page.extract_text()
            if text:
                all_text.append((page_num, text))
    
    # Combine all text
    full_text = "\n\n".join([f"--- PAGE {num} ---\n{text}" for num, text in all_text])
    
    # Look for numbered trail markers (pattern: number followed by description)
    # Pattern: number at start of line or after newline, possibly with period
    marker_pattern = r'(?:^|\n)\s*(\d+)[\.\)]\s*(.+?)(?=\n\s*\d+[\.\)]|\n\n|$)'
    
    markers = re.findall(marker_pattern, full_text, re.MULTILINE | re.DOTALL)
    
    print(f"Found {len(markers)} potential trail markers:\n")
    for i, (marker_num, description) in enumerate(markers[:30], 1):  # Show first 30
        desc_clean = description.strip()[:200]  # First 200 chars
        print(f"Marker {marker_num}: {desc_clean}...")
        if i >= 30:
            print(f"\n... (showing first 30 markers)")
            break
    
    # Also search for specific patterns that might indicate trail sections
    print("\n" + "=" * 80)
    print("SEARCHING FOR KEY SECTIONS:")
    print("=" * 80)
    
    # Look for section headers
    section_keywords = ['Trail', 'Marker', 'Point', 'Stop', 'Grove', 'Tree']
    for keyword in section_keywords:
        pattern = rf'(?i).*{keyword}.*'
        matches = re.findall(pattern, full_text, re.MULTILINE)
        if matches:
            print(f"\nFound sections with '{keyword}':")
            for match in matches[:5]:  # Show first 5
                print(f"  {match[:150]}...")
    
    # Save full text to file for manual inspection
    # Look for files in data folder (development) or current directory
    output_file = Path("data/pdf_full_text.txt")
    if not Path("data").exists():
        output_file = Path("pdf_full_text.txt")
    with open(output_file, "w", encoding="utf-8") as f:
        f.write(full_text)
    print(f"\n\nFull extracted text saved to: {output_file}")

if __name__ == "__main__":
    pdf_path = "data/North Grove Guide.pdf"
    if not os.path.exists(pdf_path):
        pdf_path = "North Grove Guide.pdf"
    find_trail_markers(pdf_path)

