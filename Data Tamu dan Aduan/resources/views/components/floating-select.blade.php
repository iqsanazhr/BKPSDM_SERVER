@props([
    'name',
    'id' => null,
    'label' => null,
    'placeholder' => '-- Pilih Option --',
    'options' => [],
    'selected' => null,
    'required' => false,
    'addLainnya' => false,
    'lainnyaLabel' => 'Lainnya / Topik Lainnya'
])

@php
    $id = $id ?? $name;
    $selectedVal = old($name, $selected);
    $selectedText = '';
    
    foreach ($options as $opt) {
        $optVal = is_array($opt) ? ($opt['id'] ?? '') : $opt;
        if ((string)$optVal === (string)$selectedVal) {
            $selectedText = is_array($opt) ? ($opt['label'] ?? '') : $opt;
            break;
        }
    }
    if ($selectedVal === 'lainnya') {
        $selectedText = $lainnyaLabel;
    }
@endphp

<div class="space-y-1.5" x-data="{ open: false, selectedId: '{{ $selectedVal }}', selectedText: '{{ addslashes($selectedText) }}' }">
    @if($label)
        <label for="{{ $id }}" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
            {{ $label }} @if($required) <span class="text-rose-500">*</span> @endif
        </label>
    @endif

    <input type="hidden" name="{{ $name }}" id="{{ $id }}" :value="selectedId" @if($required) required @endif>

    <div class="relative">
        <!-- Trigger Button -->
        <button type="button" @click="open = !open" @click.outside="open = false"
                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-left shadow-sm hover:border-indigo-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
            <span class="text-sm font-semibold truncate"
                  :class="selectedId ? 'text-gray-900 dark:text-white' : 'text-gray-400'"
                  x-text="selectedText || '{{ addslashes($placeholder) }}'">
            </span>
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0 ml-2" :class="open ? 'rotate-180 text-indigo-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Floating Popover Card -->
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
             class="absolute z-50 w-full mt-1.5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-2xl p-1.5 max-h-64 overflow-y-auto space-y-0.5"
             style="display: none;">
            
            @foreach($options as $option)
                @php
                    $val = is_array($option) ? ($option['id'] ?? '') : $option;
                    $lbl = is_array($option) ? ($option['label'] ?? '') : $option;
                    $badge = is_array($option) ? ($option['badge'] ?? null) : null;
                @endphp
                <div @click="selectedId = '{{ $val }}'; selectedText = '{{ addslashes($lbl) }}'; open = false;"
                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer group">
                    <div class="flex items-center gap-2 truncate">
                        <span class="truncate">{{ $lbl }}</span>
                        @if($badge)
                            <span class="px-2 py-0.5 text-[10px] font-mono font-medium rounded-md bg-gray-100 dark:bg-gray-800 text-gray-500 group-hover:bg-indigo-100 group-hover:text-indigo-700 dark:group-hover:bg-indigo-900/50 dark:group-hover:text-indigo-300 transition shrink-0">
                                {{ $badge }}
                            </span>
                        @endif
                    </div>
                    <svg x-show="selectedId == '{{ $val }}'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            @endforeach

            @if($addLainnya)
                <!-- Option: Lainnya -->
                <div @click="selectedId = 'lainnya'; selectedText = '{{ addslashes($lainnyaLabel) }}'; open = false;"
                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-indigo-50/80 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 transition flex items-center justify-between cursor-pointer border-t border-gray-100 dark:border-gray-800 mt-1 pt-2">
                    <span class="truncate">{{ $lainnyaLabel }}</span>
                    <svg x-show="selectedId == 'lainnya'" class="w-4 h-4 text-indigo-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            @endif
        </div>
    </div>
</div>
