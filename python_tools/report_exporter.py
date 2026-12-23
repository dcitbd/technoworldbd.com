#!/usr/bin/env python3
"""
Techno World BD — Sales CSV Report Exporter (Python Companion)
Converts exported orders JSON into a clean UTF-8 CSV report.
"""
from __future__ import annotations

import csv
import json
import sys
from pathlib import Path


def export_sales_csv(orders: list[dict], out_path: Path) -> None:
    fields = ["order_number", "customer_name", "phone", "order_role", "total", "paid_amount", "due_amount", "order_status", "created_at"]
    out_path.parent.mkdir(parents=True, exist_ok=True)
    with out_path.open("w", encoding="utf-8-sig", newline="") as f:
        writer = csv.DictWriter(f, fieldnames=fields, extrasaction="ignore")
        writer.writeheader()
        for row in orders:
            writer.writerow(row)


if __name__ == "__main__":
    if len(sys.argv) < 3:
        print("Usage: python3 python_tools/report_exporter.py <orders.json> <output.csv>")
        sys.exit(1)
    orders_data = json.loads(Path(sys.argv[1]).read_text(encoding="utf-8"))
    export_sales_csv(orders_data, Path(sys.argv[2]))
    print(f"Exported {len(orders_data)} orders to {sys.argv[2]}")
