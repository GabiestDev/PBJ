<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'hero_title' => 'Paróquia Senhor Bom Jesus',
            'hero_subtitle' => 'Uma comunidade de fé, esperança e caridade em Triunfo · Diocese de Montenegro',
            'hero_image' => '/images/matriz-senhor-bom-jesus.jpg',
            'address' => 'R. Marechal Deodoro, 89 - Centro, Triunfo - RS, 95840-000',
            'phones' => '(51) 3654-1365 / (51) 99844-6019',
            'email' => 'psbj@diocesemontenegro.org.br',
            'mass_times' => "Quinta e Sábado: 19h\nDomingo: 18h30\n1ª Sexta do mês: 15h",
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Setting::bustCache();
    }
}
