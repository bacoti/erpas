<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Database\Factories\CompanyFactory;
use Illuminate\Database\Seeder;

class IndraAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user "Indra" with personal company
        $user = User::factory()
            ->withPersonalCompany(function (CompanyFactory $factory) {
                return $factory
                    ->state([
                        'name' => 'Indra Company',
                    ])
                    ->withCompanyDefaults('IDR', 'id'); // Indonesian Rupiah & Indonesian locale
            })
            ->create([
                'name' => 'Indra',
                'email' => 'indra@erpsaas.com',
                'password' => bcrypt('password'),
                'current_company_id' => null,  // Will be set after company creation
            ]);

        // Update current_company_id after company is created
        $personalCompany = $user->ownedCompanies()->where('personal_company', true)->first();
        if ($personalCompany) {
            $user->update(['current_company_id' => $personalCompany->id]);
        }

        $this->command->info('✅ Admin user "Indra" created successfully!');
        $this->command->info('   Email: indra@erpsaas.com');
        $this->command->info('   Password: password');
    }
}
