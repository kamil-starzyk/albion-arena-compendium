<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nazwa *</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $item->name ?? '') }}"
                required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
            >
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category" class="block text-sm font-medium text-gray-700">Kategoria *</label>
            <input
                type="text"
                name="category"
                id="category"
                value="{{ old('category', $item->category ?? '') }}"
                required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
            >
            @error('category')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">URL obrazu *</label>
        <input
            type="text"
            name="image"
            id="image"
            value="{{ old('image', $item->image ?? '') }}"
            required
            placeholder="https://example.com/image.png"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
        >
        @error('image')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="border-t border-gray-200 pt-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Statystyki (opcjonalne)</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="hp" class="block text-sm font-medium text-gray-700">HP</label>
                <input
                    type="number"
                    name="hp"
                    id="hp"
                    value="{{ old('hp', $item->hp ?? '') }}"
                    min="0"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
                @error('hp')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="attack" class="block text-sm font-medium text-gray-700">Atak</label>
                <input
                    type="number"
                    name="attack"
                    id="attack"
                    value="{{ old('attack', $item->attack ?? '') }}"
                    min="0"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
                @error('attack')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="defence" class="block text-sm font-medium text-gray-700">Obrona</label>
                <input
                    type="number"
                    name="defence"
                    id="defence"
                    value="{{ old('defence', $item->defence ?? '') }}"
                    min="0"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
                @error('defence')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="durability" class="block text-sm font-medium text-gray-700">Wytrzymałość</label>
                <input
                    type="number"
                    name="durability"
                    id="durability"
                    value="{{ old('durability', $item->durability ?? '') }}"
                    min="0"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
                @error('durability')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="strength_needed" class="block text-sm font-medium text-gray-700">Wymagana siła</label>
                <input
                    type="number"
                    name="strength_needed"
                    id="strength_needed"
                    value="{{ old('strength_needed', $item->strength_needed ?? '') }}"
                    min="0"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
                @error('strength_needed')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="condition" class="block text-sm font-medium text-gray-700">Stan</label>
                <input
                    type="text"
                    name="condition"
                    id="condition"
                    value="{{ old('condition', $item->condition ?? '') }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
                @error('condition')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-3">
                <label for="condition_usage" class="block text-sm font-medium text-gray-700">Użycie</label>
                <input
                    type="text"
                    name="condition_usage"
                    id="condition_usage"
                    value="{{ old('condition_usage', $item->condition_usage ?? '') }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
                @error('condition_usage')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="flex justify-end space-x-4">
        <a href="{{ route('admin.items.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-lg">
            Anuluj
        </a>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
            {{ $submitText ?? 'Zapisz' }}
        </button>
    </div>
</div>
