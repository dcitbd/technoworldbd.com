#!/usr/bin/env python3
"""
Techno World BD — Bulk Product CSV Validator
Checks SKU uniqueness, required fields, and numeric pricing before Admin CSV upload.
Usage:
  python3 python_tools/bulk_import_validator.py path/to/products.csv
"""
from __future__ import annotations

import csv
import sys
from pathlib import Path


def validate_csv(csv_path: Path) -> list[str]:
    errors: list[str] = []
    seen_skus: set[str] = set()
    with csv_path.open("r", encoding="utf-8-sig", newline="") as f:
        reader = csv.reader(f)
        header = next(reader, None)
        if not header or len(header) < 3:
            return ["Header row must contain at least: sku,name,regular_price"]
        for line_no, row in enumerate(reader, start=2):
            if len(row) < 3:
                errors.append(f"Line {line_no}: fewer than 3 columns")
                continue
            sku = row[0].strip()
            name = row[1].strip()
            if not sku or not name:
                errors.append(f"Line {line_no}: SKU and Name are required")
            if sku in seen_skus:
                errors.append(f"Line {line_no}: duplicate SKU '{sku}'")
            seen_skus.add(sku)
            for idx, col in [(2, "regular_price"), (3, "sale_price"), (4, "reseller_price"), (5, "wholesale_price")]:
                if idx < len(row) and row[idx].strip() != "":
                    try:
                        val = float(row[idx].strip())
                        if val < 0:
                            errors.append(f"Line {line_no}: {col} cannot be negative")
                    except ValueError:
                        errors.append(f"Line {line_no}: {col} must be numeric")
    return errors


if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("Usage: python3 python_tools/bulk_import_validator.py <file.csv>")
        sys.exit(1)
    path = Path(sys.argv[1])
    if not path.is_file():
        print(f"File not found: {path}")
        sys.exit(1)
    issues = validate_csv(path)
    if issues:
        print("Validation failed:")
        for msg in issues:
            print(f" - {msg}")
        sys.exit(1)
    print("CSV validation passed cleanly.")
