<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('calendar_feeds')->select(['id', 'url'])->lazyById()->each(function (object $feed): void {
            try {
                Crypt::decryptString($feed->url);
            } catch (DecryptException) {
                DB::table('calendar_feeds')->where('id', $feed->id)->update(['url' => Crypt::encryptString($feed->url)]);
            }
        });
    }

    public function down(): void
    {
        DB::table('calendar_feeds')->select(['id', 'url'])->lazyById()->each(function (object $feed): void {
            DB::table('calendar_feeds')->where('id', $feed->id)->update(['url' => Crypt::decryptString($feed->url)]);
        });
    }
};
