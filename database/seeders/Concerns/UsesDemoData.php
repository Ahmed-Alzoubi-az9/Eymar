<?php

namespace Database\Seeders\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

trait UsesDemoData
{
    protected function ensureDemoSeedingAllowed(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException(
                'Demo seeders are disabled in production. Run them only in a local or dedicated test environment.'
            );
        }
    }

    protected function demoPassword(): string
    {
        $password = (string) env('EYMAR_DEMO_PASSWORD', 'EymarDemo#2026');

        if (strlen($password) < 12) {
            throw new RuntimeException('EYMAR_DEMO_PASSWORD must contain at least 12 characters.');
        }

        return $password;
    }

    protected function existingDemoImage(?string $candidate, ?string $current = null): ?string
    {
        foreach ([$candidate, $current] as $path) {
            if ($path && Storage::disk('public')->exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Create or update demo service-provider accounts.
     * Contractors and craftsmen are customer-role users with a related
     * service_provider_profiles record in this application's schema.
     */
    protected function seedServiceProviders(array $providers, string $providerType): void
    {
        $password = $this->demoPassword();

        foreach ($providers as $provider) {
            $existing = User::query()->where('email', $provider['email'])->first();

            $user = User::query()->updateOrCreate(
                ['email' => $provider['email']],
                [
                    'name' => $provider['name'],
                    'email_verified_at' => now(),
                    'password' => $password,
                    'role' => 'customer',
                    'phone' => $provider['phone'],
                    'location' => $provider['location'],
                    'status' => 'active',
                    'username' => $provider['username'],
                    'age' => $provider['age'],
                    'address' => $provider['address'],
                    'profile_image_path' => $this->existingDemoImage(
                        $provider['profile_image'],
                        $existing?->profile_image_path,
                    ),
                ],
            );

            $user->serviceProviderProfile()->updateOrCreate(
                [],
                [
                    'provider_type' => $providerType,
                    'experience_years' => $provider['experience_years'],
                    'previous_work' => $provider['previous_work'],
                    'pricing_basis' => $provider['pricing_basis'],
                    'service_rate' => $provider['service_rate'],
                    'is_available' => true,
                ],
            );
        }
    }
}
