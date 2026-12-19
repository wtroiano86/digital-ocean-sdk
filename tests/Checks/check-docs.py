"""Check package links, skill metadata and executable PHP examples."""
import re
import shutil
import subprocess
import tempfile
from pathlib import Path

root = Path(__file__).resolve().parents[2]
boost = root / 'resources/boost'
reference = root / 'docs/reference'
examples = {}
for doc in (root / 'README.md', root / 'CHANGELOG.md', root / 'API.md', *(root / 'docs').rglob('*.md'),
            *boost.rglob('*.md'), boost / 'guidelines/core.blade.php'):
    content = doc.read_text()
    if doc.name == 'SKILL.md':
        metadata = re.match(r'---\nname: ([a-z0-9-]+)\ndescription: (\S[^\n]+)\n---\n', content)
        if not metadata or metadata[1] != doc.parent.name or len(metadata[1]) > 64:
            raise SystemExit(f'{doc}: invalid skill name or description')
    for link in re.findall(r'\]\(([^)]+)\)', content):
        if '://' in link:
            continue
        relative, _, anchor = link.partition('#')
        target = doc.parent / relative if relative else doc
        if not target.is_file():
            raise SystemExit(f'{doc}: missing {link}')
        if anchor:
            headings = re.findall(r'^#{1,6} (.+)$', target.read_text(), re.MULTILINE)
            if anchor not in [re.sub('[^a-z0-9_-]', '', h.lower().replace(' ', '-')) for h in headings]:
                raise SystemExit(f'{doc}: missing anchor {link}')
    if doc.parent == reference:
        continue  # Generated method signatures are fragments, checked by the generator.
    for i, snippet in enumerate(re.findall(r'```php\n(.*?)```', content, re.DOTALL), 1):
        key = doc.parent.name if doc.name == 'SKILL.md' else doc.stem
        code = '<?php\n\ndeclare(strict_types=1);\n\n' + snippet
        subprocess.run(['php', '-l'], input=code, text=True, check=True, stdout=subprocess.DEVNULL)
        examples[f'{key}-{i}.php'] = code

# Keep generated tests out of the shipped package and the normal Pest suite.
temporary = root / 'tmp'
temporary.mkdir(exist_ok=True)
with tempfile.TemporaryDirectory(dir=temporary, prefix='examples-') as directory:
    stage = Path(directory)
    setup = r'''
uses(Orchestra\Testbench\TestCase::class);
beforeEach(function (): void {
    $this->app->register(WTroiano\DigitalOcean\Providers\DigitalOceanServiceProvider::class);
    config(['digitalocean.token' => 'fixture-token']);
    Illuminate\Support\Facades\Http::preventStrayRequests();
});
'''
    for name, code in examples.items():
        if name.startswith('testing-'):
            code = code.replace('declare(strict_types=1);', 'declare(strict_types=1);\n' + setup)
            name = 'Guide' + name.removeprefix('testing-').replace('.php', 'Test.php')
        (stage / name).write_text(code)
    shutil.copy(root / 'tests/Checks/examples.php', stage / 'ExamplesTest.php')
    subprocess.run(['php', 'vendor/bin/pest', str(stage)], cwd=root, check=True)
