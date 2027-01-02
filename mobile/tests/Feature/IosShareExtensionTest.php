<?php

use FirstlightUI\ShareReceiver\Build\IosShareExtension;
use FirstlightUI\ShareReceiver\Build\ShareTargets;
use Illuminate\Support\Facades\File;

function shareExtensionProject(string $pbxproj): string
{
    return IosShareExtension::pbxproj($pbxproj, 'com.techenby.sunnyhome.share', null);
}

function movesIsaLast(string $pbxproj): string
{
    return preg_replace('/(\n\t\t[0-9A-F]{24}[^\n]* = \{)(\n\t{3}isa = [^\n]*;)((?:\n\t{3}[^\n]*)*)(?=\n\t\t\};)/', '$1$3$2', $pbxproj);
}

function targetEntries(string $pbxproj, string $target): int
{
    preg_match('/\n\t\t[0-9A-F]{24} \/\* '.$target.' \*\/ = \{\n(?:\t{3}[^\n]*\n)*?\t{3}buildPhases = \((?:\n\t{3}[^\n]*)*/', $pbxproj, $matches);

    return substr_count($matches[0] ?? '', 'Embed Foundation Extensions') + substr_count($matches[0] ?? '', '/* PBXTargetDependency */');
}

beforeEach(function (): void {
    $this->project = File::get(base_path('vendor/nativephp/mobile/resources/xcode/NativePHP.xcodeproj/project.pbxproj'));
});

it('adds the share extension again after another plugin reorders the Xcode project', function (): void {
    $firstBuild = shareExtensionProject($this->project);
    $reordered = movesIsaLast($firstBuild);

    expect($reordered)->not->toBe($firstBuild)->not->toContain("= {\n\t\t\tisa = PBXNativeTarget;");

    $secondBuild = shareExtensionProject($reordered);

    expect(substr_count($secondBuild, 'productName = ShareReceiverExtension;'))->toBe(1)
        ->and(targetEntries($secondBuild, 'NativePHP'))->toBe(2)
        ->and(targetEntries($secondBuild, 'NativePHP-simulator'))->toBe(2)
        ->and(shareExtensionProject($secondBuild))->toBe($secondBuild);
});

it('leaves nothing behind when the share extension is taken out of a reordered project', function (): void {
    expect(IosShareExtension::strip(movesIsaLast(shareExtensionProject($this->project))))->toBe(movesIsaLast($this->project));
});

it('has Safari read the shared page’s structured data for the extension', function (): void {
    $plist = IosShareExtension::infoPlist(ShareTargets::fromConfig(config('share-receiver')), 'group.com.techenby.sunnyhome', 'Sunny', null);
    $script = base_path('vendor/firstlightui/share-receiver/resources/ios/Extension/'.IosShareExtension::PAGE_SCRIPT.'.js');

    expect($plist['NSExtension']['NSExtensionAttributes']['NSExtensionJavaScriptPreprocessingFile'])->toBe('ShareReceiverPage')
        ->and($plist['NSExtension']['NSExtensionAttributes']['NSExtensionActivationRule'])->toContain('"public.url"', '"com.apple.property-list"')
        ->and(File::get($script))->toContain('var ExtensionPreprocessingJS', 'application/ld+json');
});
