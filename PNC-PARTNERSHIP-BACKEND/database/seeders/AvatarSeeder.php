<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class AvatarSeeder extends Seeder
{
    /**
     * Generate a default avatar image (SVG) for users without one.
     */
    public function run(): void
    {
        // Ensure the avatars directory exists
        Storage::disk('public')->makeDirectory('avatars');

        $users = User::whereNull('avatar')->get();

        foreach ($users as $user) {
            $initials = $this->getInitials($user->name);
            $color = $this->getColorFromName($user->name);
            $filename = 'avatars/default-' . $user->id . '.svg';

            $svg = $this->generateAvatarSvg($initials, $color);

            Storage::disk('public')->put($filename, $svg);

            $user->avatar = $filename;
            $user->save();

            $this->command?->info("Avatar generated for {$user->name} ({$user->email})");
        }

        if ($users->count() === 0) {
            $this->command?->info('All users already have avatars.');
        } else {
            $this->command?->info("Generated {$users->count()} avatar(s) successfully.");
        }
    }

    /**
     * Extract initials from a full name (up to 2 characters).
     */
    private function getInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $initials = '';

        if (count($parts) >= 1) {
            $initials .= strtoupper(mb_substr($parts[0], 0, 1));
        }
        if (count($parts) >= 2) {
            $initials .= strtoupper(mb_substr($parts[count($parts) - 1], 0, 1));
        }

        return $initials ?: '?';
    }

    /**
     * Generate a consistent color from a name string.
     * Returns a palette of pleasant colors.
     */
    private function getColorFromName(string $name): string
    {
        $palette = [
            '#4A90D9', // Blue
            '#7B68EE', // Medium slate blue
            '#2ECC71', // Emerald
            '#E74C3C', // Red
            '#F39C12', // Orange
            '#9B59B6', // Purple
            '#1ABC9C', // Teal
            '#E67E22', // Deep orange
            '#3498DB', // Light blue
            '#2C3E50', // Dark blue-gray
            '#16A085', // Green sea
            '#C0392B', // Dark red
            '#8E44AD', // Dark purple
            '#D35400', // Pumpkin
            '#27AE60', // Nephritis
            '#2980B9', // Belize hole
        ];

        $index = crc32($name) % count($palette);
        return $palette[abs($index)];
    }

    /**
     * Generate an SVG avatar with initials on a colored circular background.
     */
    private function generateAvatarSvg(string $initials, string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
  <rect width="100" height="100" rx="50" fill="{$color}"/>
  <text x="50" y="50" text-anchor="middle" dominant-baseline="central" fill="#ffffff" font-size="36" font-family="Arial, Helvetica, sans-serif" font-weight="bold">{$initials}</text>
</svg>
SVG;
    }
}
