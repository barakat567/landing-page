<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Footer;

class FixFooterData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-footer-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix double-encoded JSON data in footer table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $footer = Footer::first();

        if (!$footer) {
            $this->error('No footer data found!');
            return;
        }

        // Fix contactInfo
        if (is_string($footer->contactInfo)) {
            $decoded = json_decode($footer->contactInfo, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $footer->contactInfo = $decoded;
                $this->info('Fixed contactInfo');
            }
        }

        // Fix socialLinks
        if (is_string($footer->socialLinks)) {
            $decoded = json_decode($footer->socialLinks, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $footer->socialLinks = $decoded;
                $this->info('Fixed socialLinks');
            }
        }

        // Fix navLinks
        if (is_string($footer->navLinks)) {
            $decoded = json_decode($footer->navLinks, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $footer->navLinks = $decoded;
                $this->info('Fixed navLinks');
            }
        }

        $footer->save();
        $this->info('Footer data has been fixed successfully!');
    }
}
