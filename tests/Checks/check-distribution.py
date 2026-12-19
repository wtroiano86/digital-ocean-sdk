"""Check the files Composer actually includes in the SDK archive."""
import hashlib
import json
import os
import shutil
import sys
import subprocess
import tempfile
from pathlib import Path
from zipfile import ZipFile

root = Path(__file__).resolve().parents[2]
temporary = root / "tmp"
temporary.mkdir(exist_ok=True)
with tempfile.TemporaryDirectory(dir=temporary) as directory:
    subprocess.run(["composer", "archive", "--format=zip", "--file=digital-ocean-sdk",
                    f"--dir={directory}", "--no-interaction"], cwd=root, check=True)
    with ZipFile(Path(directory) / "digital-ocean-sdk.zip") as archive:
        manifest = json.loads(archive.read("composer.json"))
        if manifest != json.loads((root / "composer.json").read_text()):
            raise SystemExit("The archive manifest differs from the source manifest.")
        shipped = {entry.filename for entry in archive.infolist() if not entry.is_dir()}
        expected = {"README.md", "API.md", "CHANGELOG.md", "composer.json"}
        for folder in ("src", "config", "docs", "resources"):
            expected.update(p.relative_to(root).as_posix() for p in (root / folder).rglob("*") if p.is_file())
        missing = expected - shipped
        unexpected = shipped - expected
        if missing or unexpected:
            raise SystemExit(f"Missing files: {sorted(missing)}; unexpected files: {sorted(unexpected)}")
    if "--consumer" in sys.argv:
        scratch = os.environ.get("RUNNER_TEMP") if os.environ.get("GITHUB_ACTIONS") else "/mnt/ai-annex/codex-scratch"
        scratch = os.environ.get("SDK_SCRATCH", scratch)
        with tempfile.TemporaryDirectory(prefix="digitalocean.", dir=scratch) as folder:
            app = Path(folder)
            package = manifest
            package["version"] = "1.0.0"
            archive = Path(directory) / "digital-ocean-sdk.zip"
            shutil.copy(archive, app / archive.name)
            package["dist"] = {"type": "zip", "url": (app / archive.name).as_uri()}
            (app / "composer.json").write_text(json.dumps({
                "name": "test/consumer",
                "require": {package["name"]: "^1.0"},
                "repositories": [{"type": "package", "package": package}],
            }))
            (app / "bootstrap/cache").mkdir(parents=True)
            (app / "bootstrap/providers.php").write_text("<?php return [];")
            shutil.copy(root / "tests/Checks/consumer.php", app)
            # Test component constraints independently of Testbench's Laravel version floor.
            preference = ["--prefer-lowest", "--prefer-stable"] if "--lowest" in sys.argv else []
            resolve = ["update", *preference] if preference else ["install"]
            subprocess.run(["composer", *resolve, "--no-dev", "--no-interaction", "--no-cache", "--no-progress"], cwd=app, check=True)
            installed = app / "vendor" / package["name"]
            with ZipFile(archive) as source:
                for name in shipped:
                    if (installed / name).read_bytes() != source.read(name):
                        raise SystemExit(f"Installed content differs: {name}")
            shutil.copy(root / "tests/Checks/component-consumer.php", app)
            subprocess.run(["php", "component-consumer.php"], cwd=app, check=True)
            # The host application supplies Laravel for package discovery and facades.
            subprocess.run(["composer", "require", "laravel/framework:^13.0", *preference, "--no-scripts",
                            "--with-all-dependencies", "--no-interaction", "--no-progress"], cwd=app, check=True)
            subprocess.run(["php", "consumer.php"], cwd=app, check=True)
            # Exercise the same archive first without Boost, then with it in a disposable development app.
            subprocess.run(["composer", "require", "--dev", "laravel/boost:2.11.2", "--with-all-dependencies", "--no-scripts",
                            "--no-interaction", "--no-progress"], cwd=app, check=True)
            for cache in ("packages.php", "services.php"):
                (app / "bootstrap/cache" / cache).unlink(missing_ok=True)
            (app / "storage/framework/views").mkdir(parents=True, exist_ok=True)
            shutil.copy(root / "tests/Checks/boost-consumer.php", app)
            subprocess.run(["php", "boost-consumer.php"], cwd=app, check=True,
                           env={**os.environ, "APP_ENV": "local", "HOME": str(app)})
        # Retain the exact ZIP that passed all three consumer checks.
        release = temporary / "release"
        release.mkdir(exist_ok=True)
        target = release / archive.name
        shutil.copyfile(archive, target)
        digest = hashlib.sha256(target.read_bytes()).hexdigest()
        target.with_suffix(".zip.sha256").write_text(f"{digest}  {target.name}\n")
print(f"Verified {len(expected)} required archive files.")
