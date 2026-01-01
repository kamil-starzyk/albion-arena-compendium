@props(['item'])

<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-start space-x-4">
        <div class="flex-shrink-0">
            <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-20 h-20 object-cover rounded">
        </div>
        <div class="flex-1 min-w-0">
            <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $item->name }}</h3>
            <p class="text-sm text-gray-500">{{ $item->category }}</p>

            <div class="mt-3 space-y-1">
                @if($item->hp)
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">HP:</span>
                        <span class="text-gray-600">{{ $item->hp }}</span>
                    </div>
                @endif

                @if($item->attack)
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">Atak:</span>
                        <span class="text-gray-600">{{ $item->attack }}</span>
                    </div>
                @endif

                @if($item->defence)
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">Obrona:</span>
                        <span class="text-gray-600">{{ $item->defence }}</span>
                    </div>
                @endif

                @if($item->durability)
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">Wytrzymałość:</span>
                        <span class="text-gray-600">{{ $item->durability }}</span>
                    </div>
                @endif

                @if($item->condition)
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">Stan:</span>
                        <span class="text-gray-600">{{ $item->condition }}</span>
                    </div>
                @endif

                @if($item->strength_needed)
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">Wymagana siła:</span>
                        <span class="text-gray-600">{{ $item->strength_needed }}</span>
                    </div>
                @endif

                @if($item->condition_usage)
                    <div class="text-sm">
                        <span class="font-medium text-gray-700">Użycie:</span>
                        <span class="text-gray-600">{{ $item->condition_usage }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
