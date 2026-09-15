<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Pastoral;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@paroquiabomjesus.org',
            'role' => 'admin',
        ]);

        // Create social media user
        $social = User::factory()->create([
            'name' => 'Comunicação',
            'email' => 'comunicacao@paroquiabomjesus.org',
            'role' => 'social_media',
        ]);

        // Create parish history page
        Page::create([
            'title' => 'História da Paróquia',
            'slug' => 'historia',
            'content' => '<p>A <strong>Igreja Matriz Senhor Bom Jesus do Triunfo</strong> carrega uma trajetória que se confunde com a própria fundação do município de <strong>Triunfo, no Rio Grande do Sul</strong>. Sua história teve início no ano de <strong>1754</strong>, na localidade originalmente conhecida como <strong>Forquilha</strong> — ponto onde o Rio Taquari deságua no Rio Jacuí.</p>

<p>A construção da capela começou naquele mesmo período, e a paróquia foi oficialmente instalada em <strong>9 de janeiro de 1757</strong> pelo <strong>Padre Thomás Clarque</strong>, consolidando-se como a <strong>terceira mais antiga de todo o estado</strong>.</p>

<p>Para compor o altar do novo templo, as principais imagens sacras — incluindo a do <strong>Senhor Bom Jesus do Triunfo</strong>, a de <strong>Nossa Senhora do Rosário</strong> e o <strong>Esplendor do Divino Espírito Santo</strong> — foram trazidas diretamente de <strong>Portugal</strong>.</p>

<p>Nossa missão é <em>"Anunciar o Evangelho e promover a dignidade humana"</em>, seguindo o exemplo de Cristo Bom Pastor, através das celebrações, das pastorais e do serviço aos irmãos.</p>',
            'is_active' => true,
        ]);

        // Create additional pages
        Page::create([
            'title' => 'Informações Gerais',
            'slug' => 'informacoes',
            'content' => '<h2>Horários de Missa (Matriz)</h2>

<table>
<thead>
<tr><th>Dia</th><th>Horários</th></tr>
</thead>
<tbody>
<tr><td>Quinta e Sábado</td><td>19h00</td></tr>
<tr><td>Domingo</td><td>18h30</td></tr>
<tr><td>1ª Sexta-feira do mês</td><td>15h00</td></tr>
</tbody>
</table>

<h2>Pároco</h2>
<p><img src="/images/padre-alexandre.webp" alt="Pe. Alexandre Baptista de Oliveira" width="220" style="border-radius: 0.75rem;"></p>
<p>Pe. Alexandre Baptista de Oliveira</p>

<h2>Secretaria Paroquial</h2>
<p>R. Marechal Deodoro, 89 - Centro, Triunfo/RS - CEP 95840-000<br>
<strong>Telefone:</strong> (51) 3654-1365 / (51) 99844-6019<br>
<strong>E-mail:</strong> psbj@diocesemontenegro.org.br</p>

<h2>Sacramentos</h2>
<ul>
    <li><strong>Batismo:</strong> Preparação nos primeiros sábados do mês às 14h</li>
    <li><strong>Primeira Eucaristia:</strong> Inscrições na secretaria</li>
    <li><strong>Crisma:</strong> Preparação bienal para jovens a partir de 14 anos</li>
    <li><strong>Matrimônio:</strong> Agendamento com 6 meses de antecedência</li>
</ul>',
            'is_active' => true,
        ]);

        // Create pastorals
        $pastorals = [
            [
                'name' => 'Pastoral da Criança',
                'description' => 'Acompanhamento de gestantes e crianças de 0 a 6 anos, promovendo saúde, nutrição e desenvolvimento integral.',
                'meeting_time' => '14:00:00',
                'is_active' => true,
            ],
            [
                'name' => 'Pastoral da Juventude',
                'description' => 'Evangelização e formação de jovens, promovendo encontros, retiros e missão.',
                'meeting_time' => '19:30:00',
                'is_active' => true,
            ],
            [
                'name' => 'Pastoral Familiar',
                'description' => 'Apoio às famílias através de encontros, aconselhamento e preparação para o matrimônio.',
                'meeting_time' => '20:00:00',
                'is_active' => true,
            ],
            [
                'name' => 'Ministério de Música',
                'description' => 'Animação litúrgica através do canto e música nas celebrações.',
                'meeting_time' => '19:00:00',
                'is_active' => true,
            ],
            [
                'name' => 'Catequese',
                'description' => 'Iniciação cristã de crianças, adolescentes e adultos para os sacramentos.',
                'meeting_time' => '09:00:00',
                'is_active' => true,
            ],
            [
                'name' => 'Pastoral do Dízimo',
                'description' => 'Conscientização e organização do dízimo como expressão de gratidão e partilha.',
                'meeting_time' => '19:30:00',
                'is_active' => true,
            ],
        ];

        $created = [];
        foreach ($pastorals as $p) {
            $created[$p['name']] = Pastoral::create($p);
        }

        // Create sample agents (coordinators) for each pastoral
        $agents = [
            'Pastoral da Criança' => [
                ['name' => 'Maria Aparecida Souza', 'role' => 'Coordenadora', 'contact' => '(51) 99911-2233'],
                ['name' => 'Joana Pereira Lima', 'role' => 'Vice-coordenadora', 'contact' => '(51) 99922-3344'],
            ],
            'Pastoral da Juventude' => [
                ['name' => 'Pedro Henrique Alves', 'role' => 'Coordenador', 'contact' => '(51) 99933-4455'],
                ['name' => 'Ana Clara Ribeiro', 'role' => 'Secretária', 'contact' => '(51) 99944-5566'],
            ],
            'Pastoral Familiar' => [
                ['name' => 'José Carlos Mendes', 'role' => 'Coordenador', 'contact' => '(51) 99955-6677'],
                ['name' => 'Rosa Maria Mendes', 'role' => 'Vice-coordenadora', 'contact' => '(51) 99966-7788'],
            ],
            'Ministério de Música' => [
                ['name' => 'Lucas Ferreira Costa', 'role' => 'Coordenador', 'contact' => '(51) 99977-8899'],
                ['name' => 'Mariana Oliveira', 'role' => 'Vocalista', 'contact' => '(51) 99988-9900'],
            ],
            'Catequese' => [
                ['name' => 'Terezinha de Jesus', 'role' => 'Coordenadora', 'contact' => '(51) 99999-0011'],
                ['name' => 'Carlos Eduardo Pinto', 'role' => 'Catequista', 'contact' => '(51) 99900-1122'],
            ],
            'Pastoral do Dízimo' => [
                ['name' => 'Antônio Carlos Rocha', 'role' => 'Coordenador', 'contact' => '(51) 99911-3344'],
                ['name' => 'Francisca das Chagas', 'role' => 'Tesoureira', 'contact' => '(51) 99922-4455'],
            ],
        ];

        foreach ($agents as $pastoralName => $list) {
            foreach (array_values($list) as $i => $a) {
                \App\Models\Agent::create($a + [
                    'pastoral_id' => $created[$pastoralName]->id,
                    'is_active' => true,
                    'order' => $i,
                ]);
            }
        }

        // Create sample events
        $events = [
            [
                'title' => 'Festa do Padroeiro - Senhor Bom Jesus',
                'description' => 'Grande festa em honra ao nosso padroeiro. Teremos novena, procissão, missa solene e quermesse.',
                'start_time' => now()->addDays(30)->setTime(18, 0),
                'end_time' => now()->addDays(30)->setTime(23, 0),
                'location' => 'Praça da Matriz',
                'is_active' => true,
            ],
            [
                'title' => 'Retiro de Carnaval',
                'description' => 'Retiro espiritual para jovens e adultos durante o carnaval. Momentos de oração, formação e convivência.',
                'start_time' => now()->addDays(60)->setTime(8, 0),
                'end_time' => now()->addDays(62)->setTime(17, 0),
                'location' => 'Casa de Retiros São José',
                'is_active' => true,
            ],
            [
                'title' => 'Missa de Envio dos Missionários',
                'description' => 'Envido dos missionários que irão às comunidades rurais no mês das missões.',
                'start_time' => now()->addDays(15)->setTime(19, 0),
                'location' => 'Igreja Matriz',
                'is_active' => true,
            ],
        ];

        foreach ($events as $e) {
            \App\Models\Event::create($e);
        }

        // Create sample posts
        $posts = [
            [
                'title' => 'Início do Ano Catequético 2024',
                'excerpt' => 'As inscrições para a catequese estão abertas. Venha fazer parte!',
                'content' => '<p>Informamos a toda comunidade que as <strong>inscrições para o ano catequético de 2024</strong> estão abertas na secretaria paroquial.</p>

<p><strong>Documentos necessários:</strong></p>
<ul>
    <li>Certidão de nascimento (cópia)</li>
    <li>Comprovante de batismo (se já batizado)</li>
    <li>Foto 3x4</li>
    <li>Comprovante de residência</li>
</ul>

<p>As turmas são para:</p>
<ul>
    <li>Pré-catequese (6-7 anos)</li>
    <li>1ª Eucaristia (8-10 anos)</li>
    <li>Perseverança (11-13 anos)</li>
    <li>Crisma (14+ anos)</li>
</ul>

<p>Venha crescer na fé conosco!</p>',
                'published_at' => now()->subDays(5),
                'user_id' => $social->id,
                'is_published' => true,
            ],
            [
                'title' => 'Campanha da Fraternidade 2024',
                'excerpt' => 'Este ano o tema é "Fraternidade e Amizade Social". Participe!',
                'content' => '<p>A <strong>Campanha da Fraternidade 2024</strong> tem como tema <em>"Fraternidade e Amizade Social"</em> e lema <em>"Vós sois todos irmãos"</em> (Mt 23,8).</p>

<p>Durante a Quaresma, somos convidados a refletir sobre a importância da fraternidade e da amizade social na construção de uma sociedade mais justa e solidária.</p>

<h3>Como participar:</h3>
<ol>
    <li>Participe das reflexões semanais nas comunidades</li>
    <li>Contribua com a coleta da Campanha (Domingo de Ramos)</li>
    <li>Pratique gestos concretos de solidariedade</li>
</ol>

<p>Juntos podemos transformar realidades!</p>',
                'published_at' => now()->subDays(12),
                'user_id' => $social->id,
                'is_published' => true,
            ],
            [
                'title' => 'Nova Imagem do Senhor Bom Jesus',
                'excerpt' => 'A paróquia recebeu uma nova imagem do padroeiro, doada por uma família devota.',
                'content' => '<p>Com grande alegria, comunicamos que a Paróquia Senhor Bom Jesus recebeu uma <strong>nova imagem do Senhor Bom Jesus</strong>, doada pela família Silva em ação de graças.</p>

<p>A imagem, esculpida em madeira nobre, foi abençoada na missa das 19h do último domingo e agora encontra-se exposta na capela do Santíssimo para veneração dos fiéis.</p>

<p>Agradecemos à família doadora por este gesto de fé e generosidade. Que o Senhor Bom Jesus abençoe ricamente a todos!</p>',
                'published_at' => now()->subDays(20),
                'user_id' => $admin->id,
                'is_published' => true,
            ],
        ];

        foreach ($posts as $p) {
            \App\Models\Post::create($p);
        }

        $this->call(CommunitySeeder::class);
        $this->call(SettingsSeeder::class);
        $this->call(PhotoSeeder::class);
    }
}