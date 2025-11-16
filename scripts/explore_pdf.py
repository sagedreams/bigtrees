#!/usr/bin/env python3
"""
Script to explore the structure of the North Grove Guide PDF
"""

import pdfplumber
import json
from pathlib import Path

def explore_pdf(pdf_path):
    """Extract and display PDF content to understand structure"""
    
    pdf_file = Path(pdf_path)
    if not pdf_file.exists():
        print(f"Error: PDF file not found at {pdf_path}")
        return
    
    print(f"Exploring PDF: {pdf_path}\n")
    print("=" * 80)
    
    with pdfplumber.open(pdf_path) as pdf:
        print(f"Total pages: {len(pdf.pages)}\n")
        
        # Extract text from all pages
        for page_num, page in enumerate(pdf.pages, start=1):
            print(f"\n{'=' * 80}")
            print(f"PAGE {page_num}")
            print(f"{'=' * 80}\n")
            
            # Extract text
            text = page.extract_text()
            if text:
                print("TEXT CONTENT:")
                print(text)
                print("\n")
            
            # Check for tables
            tables = page.extract_tables()
            if tables:
                print(f"Found {len(tables)} table(s) on page {page_num}:")
                for i, table in enumerate(tables, start=1):
                    print(f"\nTable {i}:")
                    for row in table:
                        print(row)
                print("\n")
            
            # Extract words with positions (for structure analysis)
            words = page.extract_words()
            if words:
                print(f"Found {len(words)} words on page {page_num}")
                # Show first 20 words with their positions
                print("\nFirst 20 words with positions:")
                for word in words[:20]:
                    print(f"  '{word['text']}' at ({word['x0']:.1f}, {word['top']:.1f})")
            
            # Show all pages

if __name__ == "__main__":
    # Look for PDF in data folder (development) or current directory
    pdf_path = "data/North Grove Guide.pdf"
    if not os.path.exists(pdf_path):
        pdf_path = "North Grove Guide.pdf"
    explore_pdf(pdf_path)

