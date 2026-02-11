<div>
    <button wire:click="toggleFavorite" class="px-4 py-2 {{ $isFavorited ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-600 hover:bg-gray-700' }} text-white rounded-lg">
        {{ $isFavorited ? 'Usuń z ulubionych' : 'Dodaj do ulubionych' }}
    </button>
</div>