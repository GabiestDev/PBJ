<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Configurações';

    protected static ?string $navigationLabel = 'Configurações do Site';

    protected static ?string $title = 'Configurações do Site';

    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::allCached());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Cabeçalho da Página Inicial')
                    ->schema([
                        Forms\Components\TextInput::make('hero_title')
                            ->label('Título principal')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('hero_subtitle')
                            ->label('Subtítulo')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('hero_image')
                            ->label('Foto de fundo')
                            ->image()
                            ->directory('settings')
                            ->imageEditor()
                            ->imageEditorAspectRatios(['16:9'])
                            ->maxSize(4096)
                            ->helperText('Deixe vazio para manter a foto atual da Matriz.')
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Contato e Rodapé')
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->label('Endereço')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('phones')
                            ->label('Telefones')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('mass_times')
                            ->label('Horários de Missa (rodapé)')
                            ->rows(4)
                            ->helperText('Um horário por linha.')
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        if (empty($data['hero_image'])) {
            unset($data['hero_image']);
        }

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        Setting::bustCache();

        Notification::make()
            ->title('Configurações salvas com sucesso!')
            ->success()
            ->send();
    }
}
