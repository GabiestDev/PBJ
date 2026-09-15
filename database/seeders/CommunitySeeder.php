<?php

namespace Database\Seeders;

use App\Models\Community;
use Illuminate\Database\Seeder;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $communities = [
            [
                'name' => 'Igreja Matriz Senhor Bom Jesus',
                'type' => Community::TYPE_MATRIZ,
                'address' => 'R. Marechal Deodoro, 89 - Centro, Triunfo/RS - CEP 95840-000',
                'mass_times' => "Quinta e Sábado: 19h00\nDomingo: 18h30\n1ª Sexta-feira do mês: 15h00",
                'description' => 'Igreja matriz da Paróquia Senhor Bom Jesus (Área Pastoral Montenegro, Diocese de Montenegro), coração da vida comunitária e das grandes celebrações.',
                'contact' => '(51) 3654-1365 / (51) 99844-6019',
                'order' => 0,
            ],
            [
                'name' => 'Capela Nossa Senhora Aparecida',
                'type' => Community::TYPE_CAPELA,
                'address' => 'Rua das Palmeiras, 456 - Bairro Alto',
                'mass_times' => "Domingos: 08h\nQuartas-feiras: 19h30",
                'description' => 'Comunidade dedicada a Nossa Senhora Aparecida, com forte participação das famílias do bairro.',
                'order' => 1,
            ],
            [
                'name' => 'Capela São José',
                'type' => Community::TYPE_CAPELA,
                'address' => 'Estrada Rural, km 12 - Zona Rural',
                'mass_times' => "Sábados: 17h\nPrimeiras sextas-feiras: 19h",
                'description' => 'Comunidade rural sob o patrocínio de São José, guardião das famílias do campo.',
                'order' => 2,
            ],
            [
                'name' => 'Capela Santa Rita de Cássia',
                'type' => Community::TYPE_CAPELA,
                'address' => 'Rua do Comércio, 789 - Vila Nova',
                'mass_times' => "Domingos: 10h\nDia 22 de cada mês: 19h (Novena de Santa Rita)",
                'description' => 'Comunidade devota de Santa Rita de Cássia, padroeira das causas impossíveis.',
                'order' => 3,
            ],
        ];

        foreach ($communities as $c) {
            Community::firstOrCreate(
                ['name' => $c['name']],
                $c + ['is_active' => true]
            );
        }
    }
}
