<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Laravel\Boost\Contracts\SupportsSkills;
use Laravel\Boost\Install\GuidelineComposer;
use Laravel\Boost\Install\GuidelineConfig;
use Laravel\Boost\Install\SkillComposer;
use Laravel\Boost\Install\SkillWriter;
use Laravel\Boost\Install\ThirdPartyPackage;
use Laravel\Roster\ProjectManager;
use WTroiano\DigitalOcean\Facades\DigitalOcean;

require __DIR__.'/vendor/autoload.php';

$app = Application::configure(basePath: __DIR__)->create();
$app->make(Kernel::class)->bootstrap();
$package = 'wtroiano/digital-ocean-sdk';
$project = $app->make(ProjectManager::class);
$found = ThirdPartyPackage::discover($project)->get($package);
throw_if(! $found?->hasGuidelines || ! $found->hasSkills, RuntimeException::class, 'Boost did not discover the installed SDK.');

$config = new GuidelineConfig;
$config->aiGuidelines = [$package];
$guidelines = $app->make(GuidelineComposer::class)->config($config);
$rendered = $guidelines->guidelines()->get($package.'/core');
throw_if(! ($rendered['third_party'] ?? false) || ! str_contains($rendered['content'], 'DIGITALOCEAN_TOKEN')
    || ! str_contains($guidelines->compose(), DigitalOcean::class), RuntimeException::class, 'Boost could not render the SDK guideline.');

$skills = new SkillComposer($project, $config)->skills();
$agent = new class implements SupportsSkills
{
    public function skillsPath(): string
    {
        return 'fixture-agent/skills';
    }
};
$writer = new SkillWriter($agent);
$source = InstalledVersions::getInstallPath($package).'/resources/boost/skills';
foreach (['digitalocean-api' => 'actions.md', 'digitalocean-testing' => 'cases.md'] as $name => $reference) {
    $skill = $skills->get($name);
    throw_if($skill?->package !== $package || $skill->name !== $name || mb_trim($skill->description) === '', RuntimeException::class, "Invalid Boost metadata for {$name}.");

    throw_if($writer->write($skill) !== SkillWriter::SUCCESS, RuntimeException::class, "Could not install {$name}.");

    foreach (['SKILL.md', 'references/'.$reference] as $file) {
        $target = __DIR__.'/'.$agent->skillsPath().'/'.$name.'/'.$file;
        throw_if(! is_file($target) || file_get_contents($target) !== file_get_contents($source.'/'.$name.'/'.$file), RuntimeException::class, "Boost did not copy {$name}/{$file} intact.");
    }
}

echo 'Verified Boost '.InstalledVersions::getPrettyVersion('laravel/boost')." discovery, guideline rendering and both skills with references.\n";
