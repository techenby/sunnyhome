<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Native\Mobile\Concerns\PackagesIos;

beforeEach(function (): void {
    $this->iosPath = sys_get_temp_dir().'/sunny-ios-export-'.uniqid();
    File::ensureDirectoryExists($this->iosPath.'/build/NativePHP.xcarchive/Products/Applications/NativePHP.app');

    config(['nativephp.app_id' => 'com.techenby.sunnyhome', 'nativephp.development_team' => 'TEAM123456']);
    putenv('EXTRACTED_PROVISIONING_PROFILE_UUID=app-profile-uuid');

    $this->packager = new class
    {
        use PackagesIos;

        public object $components;

        public function __construct()
        {
            $this->components = new class
            {
                public function twoColumnDetail(string $first, ?string $second = null): void {}
            };
        }

        public function option(string $key): ?string
        {
            return $key === 'export-method' ? 'app-store' : null;
        }

        protected function restrictToInternalTestFlight(): bool
        {
            return false;
        }

        public function exportOptions(string $basePath): string
        {
            return File::get($this->createExportOptions($basePath));
        }
    };
});

afterEach(function (): void {
    putenv('EXTRACTED_PROVISIONING_PROFILE_UUID');
    File::deleteDirectory($this->iosPath);
});

function exportProfiles(string $plist): array
{
    $dict = simplexml_load_string($plist)->xpath('//key[.="provisioningProfiles"]/following-sibling::dict[1]')[0];

    return array_combine(array_map(strval(...), $dict->xpath('key')), array_map(strval(...), $dict->xpath('string')));
}

it('exports the share extension with the profile it was archived with', function (): void {
    File::ensureDirectoryExists($this->iosPath.'/build/NativePHP.xcarchive/Products/Applications/NativePHP.app/PlugIns/ShareReceiverExtension.appex');
    Process::fake([
        '*plutil*' => Process::result("com.techenby.sunnyhome.share\n"),
        '*security*' => Process::result("<dict>\n\t<key>UUID</key>\n\t<string>share-profile-uuid</string>\n</dict>"),
    ]);

    expect(exportProfiles($this->packager->exportOptions($this->iosPath)))->toBe([
        'com.techenby.sunnyhome' => 'app-profile-uuid',
        'com.techenby.sunnyhome.share' => 'share-profile-uuid',
    ]);
});

it('exports only the app profile when the build has no extensions', function (): void {
    Process::fake();

    expect(exportProfiles($this->packager->exportOptions($this->iosPath)))->toBe([
        'com.techenby.sunnyhome' => 'app-profile-uuid',
    ]);
    Process::assertNothingRan();
});
