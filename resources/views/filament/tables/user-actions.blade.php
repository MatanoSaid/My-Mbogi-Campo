<div class="flex flex-wrap gap-4">
    <x-filament::button
        size="sm"
        icon="heroicon-o-eye"
        tag="a"
        href="{{ \App\Filament\Resources\UserResource::getUrl('view', ['record' => $record->id]) }}"
        color="primary"
    >
        View
    </x-filament::button>
    <x-filament::button
        size="sm"
        icon="heroicon-o-pencil"
        tag="a"
        href="{{ \App\Filament\Resources\UserResource::getUrl('edit', ['record' => $record->id]) }}"
        color="gray"
    >
        Edit
    </x-filament::button>
    <x-filament::button
        size="sm"
        icon="heroicon-o-trash"
        color="danger"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', { id: 'delete-user-{{ $record->id }}' })"
    >
        Delete
    </x-filament::button>
</div>