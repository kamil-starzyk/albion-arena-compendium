let debounceTimer;

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');

    if (!searchInput) return;

    const resultsContainer = document.getElementById('results');
    const loadingIndicator = document.getElementById('loading');
    const noResultsMessage = document.getElementById('no-results');

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();

        clearTimeout(debounceTimer);

        if (query.length === 0) {
            resultsContainer.innerHTML = '';
            hideLoading();
            hideNoResults();
            return;
        }

        showLoading();
        hideNoResults();

        debounceTimer = setTimeout(function() {
            performSearch(query);
        }, 300);
    });

    function performSearch(query) {
        axios.get('/search', {
            params: { query: query }
        })
        .then(function(response) {
            hideLoading();
            displayResults(response.data);
        })
        .catch(function(error) {
            hideLoading();
            console.error('Search error:', error);
            resultsContainer.innerHTML = '<div class="col-span-full text-center text-red-600">Wystąpił błąd podczas wyszukiwania.</div>';
        });
    }

    function displayResults(items) {
        resultsContainer.innerHTML = '';

        if (items.length === 0) {
            showNoResults();
            return;
        }

        hideNoResults();

        items.forEach(function(item) {
            const card = createItemCard(item);
            resultsContainer.innerHTML += card;
        });
    }

    function createItemCard(item) {
        let statsHtml = '';

        if (item.hp) {
            statsHtml += `
                <div class="text-sm">
                    <span class="font-medium text-gray-700">HP:</span>
                    <span class="text-gray-600">${item.hp}</span>
                </div>
            `;
        }

        if (item.attack) {
            statsHtml += `
                <div class="text-sm">
                    <span class="font-medium text-gray-700">Atak:</span>
                    <span class="text-gray-600">${item.attack}</span>
                </div>
            `;
        }

        if (item.defence) {
            statsHtml += `
                <div class="text-sm">
                    <span class="font-medium text-gray-700">Obrona:</span>
                    <span class="text-gray-600">${item.defence}</span>
                </div>
            `;
        }

        if (item.durability) {
            statsHtml += `
                <div class="text-sm">
                    <span class="font-medium text-gray-700">Wytrzymałość:</span>
                    <span class="text-gray-600">${item.durability}</span>
                </div>
            `;
        }

        if (item.condition) {
            statsHtml += `
                <div class="text-sm">
                    <span class="font-medium text-gray-700">Stan:</span>
                    <span class="text-gray-600">${item.condition}</span>
                </div>
            `;
        }

        if (item.strength_needed) {
            statsHtml += `
                <div class="text-sm">
                    <span class="font-medium text-gray-700">Wymagana siła:</span>
                    <span class="text-gray-600">${item.strength_needed}</span>
                </div>
            `;
        }

        if (item.condition_usage) {
            statsHtml += `
                <div class="text-sm">
                    <span class="font-medium text-gray-700">Użycie:</span>
                    <span class="text-gray-600">${item.condition_usage}</span>
                </div>
            `;
        }

        return `
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <img src="${item.image}" alt="${item.name}" class="w-20 h-20 object-cover rounded" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">${item.name}</h3>
                        <p class="text-sm text-gray-500">${item.category}</p>
                        <div class="mt-3 space-y-1">
                            ${statsHtml}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function showLoading() {
        loadingIndicator.classList.remove('hidden');
    }

    function hideLoading() {
        loadingIndicator.classList.add('hidden');
    }

    function showNoResults() {
        noResultsMessage.classList.remove('hidden');
    }

    function hideNoResults() {
        noResultsMessage.classList.add('hidden');
    }
});
