<?php

namespace App\Filament\Pages;

use App\Filament\BaseContentPage;

class Chat extends BaseContentPage
{
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Aplicações';
    protected static ?string $navigationLabel = 'Chat';
    protected static ?int $navigationSort = 4;
    protected static ?string $slug = 'chat';
    protected static string $view = 'filament.pages.content.chat';
}
