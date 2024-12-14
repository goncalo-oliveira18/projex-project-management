<section class="searchBox {{ $additionalClasses ?? '' }}">
    <form id="search-form" action="{{ $formAction }}" method="GET">
        <div class="search-form-container">
            <div class="search-container" style="position: relative;">
                <input
                        type="text"
                        id="search-input"
                        class="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="{{ $placeholder ?? 'Search...' }}"
                        autocomplete="off"
                        @if (!empty($filters))
                            style="padding-right: 14rem;"
                        @else
                            style="padding-right: 3rem;"
                        @endif
                >
                <aside id="search_buttons">
                    <i
                            class="fa fa-times-circle clear-icon"
                            id="clear-input"
                            style="display: {{ $search ? 'block' : 'none' }};">
                    </i>
                    {{-- Optional Filter Dropdown --}}
                    @if (!empty($filters))
                        <div class="filter-dropdown">
                            @php
                                $currentFilter = $currentFilter ?? $filters[0]; // Default to the first filter in the list if no current filter is set
                                $options = $filters;
                            @endphp

                            <select id="filter-select" name="filter">
                                @foreach ($options as $option)
                                    <option
                                            value="{{ $option === 'All Priorities' ? '' : $option }}"
                                            {{ $currentFilter === $option || ($option === 'All Priorities' && !$currentFilter) ? 'selected' : '' }}
                                    >
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </form>

    {{-- Display the search query if it is not empty --}}
    @if (!empty($search))
        <div class="search-query-display">
            <p>Showing results for: <strong>{{ $search }}</strong></p>
        </div>
    @endif

    {{-- Results Container --}}
    <ol id="results-container" data-url="{{ $resultsUrl }}">
        @if ($search && $results->isEmpty())
            <p>No results found for "{{ $search }}".</p>
        @elseif ($search)
            @foreach ($results as $result)
                <li class="search-result">
                    <a href="{{ $result['url'] }}">
                        <p class="result-name">{{ $result['name'] }}</p>
                        <p class="result-description">{{ $result['description'] }}</p>
                    </a>
                </li>
            @endforeach
        @endif
    </ol>
</section>
