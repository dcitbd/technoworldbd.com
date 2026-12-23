#!/usr/bin/env python3
"""
Techno World BD — Full Site & Database ZIP Backup Utility
Usage on cPanel SSH or Cron:
  python3 python_tools/backup_manager.py
"""
from __future__ import annotations

import datetime
import os
import zipfile
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parent.parent
BACKUP_DIR = BASE_DIR / "storage" / "backups"
EXCLUDE_DIRS = {"backups", "__pycache__", ".git"}


def create_site_backup() -> Path:
    BACKUP_DIR.mkdir(parents=True, exist_ok=True)
    stamp = datetime.datetime.now().strftime("%Y%m%d_%H%M%S")
    archive_path = BACKUP_DIR / f"twbd_site_backup_{stamp}.zip"

    with zipfile.ZipFile(archive_path, "w", compression=zipfile.ZIP_DEFLATED) as zf:
        for root, dirs, files in os.walk(BASE_DIR):
            dirs[:] = [d for d in dirs if d not in EXCLUDE_DIRS]
            for filename in files:
                file_path = Path(root) / filename
                rel_path = file_path.relative_to(BASE_DIR)
                zf.write(file_path, arcname=str(rel_path))

    return archive_path


if __name__ == "__main__":
    out = create_site_backup()
    print(f"Backup created successfully: {out}")
