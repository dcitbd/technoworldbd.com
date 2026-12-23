#!/usr/bin/env python3
"""
Techno World BD — Order Fraud Risk Scorer (Python Companion)
Computes risk score from order JSON/CSV input.
"""
from __future__ import annotations

import json
import sys
from typing import Any


def score_customer(orders: list[dict[str, Any]]) -> dict[str, Any]:
    total = len(orders)
    cancelled = sum(1 for o in orders if str(o.get("order_status", "")).lower() in {"cancelled", "returned"})
    delivered = sum(1 for o in orders if str(o.get("order_status", "")).lower() == "delivered")
    cancel_rate = round((cancelled / total) * 100, 1) if total > 0 else 0.0

    if cancelled >= 3 or (total >= 2 and cancel_rate >= 50):
        level = "High"
    elif cancelled >= 1 or (total >= 1 and cancel_rate >= 25):
        level = "Medium"
    else:
        level = "Low"

    return {
        "total_orders": total,
        "delivered": delivered,
        "cancelled_returned": cancelled,
        "cancel_rate_percent": cancel_rate,
        "risk_level": level,
    }


if __name__ == "__main__":
    raw = sys.stdin.read().strip()
    data = json.loads(raw) if raw else []
    print(json.dumps(score_customer(data), ensure_ascii=False, indent=2))
