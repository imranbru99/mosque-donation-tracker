<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MasjidGiftResource\Pages;
use App\Models\MasjidGift;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MasjidGiftResource extends Resource
{
    protected static ?string $model = MasjidGift::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Donations';

    protected static ?string $modelLabel = 'Mosque Donation Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('donor_name')->label('Donor')->required()->maxLength(180),
                Forms\Components\DatePicker::make('given_on')->label('Given'),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\Select::make('purpose')->label('Purpose')->options(['general' => 'General', 'zakat' => 'Zakat', 'building' => 'Building', 'iftar' => 'Iftar', 'school' => 'School'])->required(),
                Forms\Components\TextInput::make('receipt_no')->label('Receipt')->required()->maxLength(180),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('donor_name')->label('Donor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('given_on')->label('Given')->date()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('purpose')->label('Purpose')->badge()->searchable(),
                Tables\Columns\TextColumn::make('receipt_no')->label('Receipt')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
