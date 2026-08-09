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
        <label for="{{ $id }}" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
            {{ $label }} @if($required) <span class="text-rose-500">*</span> @endif
        </label>
    @endif

    <input type="hidden" name="{{ $name }}" id="{{ $id }}" :value="selectedId" @if($required) required @endif>

    <div class="relative">
        <!-- Trigger Button -->
        <button type="button" @click="open = !open" @click.outside="open = false"
                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 text-left shadow-xs hover:border-[#2b4bab] focus:border-[#2b4bab] focus:ring-2 focus:ring-[#2b4bab]/20 focus:outline-none transition flex items-center justify-between cursor-pointer">
            <span class="text-xs sm:text-sm font-semibold truncate"
                  :class="selectedId ? 'text-slate-900' : 'text-slate-400'"
                  x-text="selectedText || '{{ addslashes($placeholder) }}'">
            </span>
            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="open ? 'rotate-180 text-[#2b4bab]' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
             class="absolute z-50 w-full mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-2xl p-1.5 max-h-64 overflow-y-auto space-y-0.5"
             style="display: none;">
            
            @foreach($options as $option)
                @php
                    $val = is_array($option) ? ($option['id'] ?? '') : $option;
                    $lbl = is_array($option) ? ($option['label'] ?? '') : $option;
                    $badge = is_array($option) ? ($option['badge'] ?? null) : null;
                @endphp
                <div @click="selectedId = '{{ $val }}'; selectedText = '{{ addslashes($lbl) }}'; open = false;"
                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#2b4bab] transition flex items-center justify-between cursor-pointer group">
                    <div class="flex items-center gap-2 truncate">
                        <span class="truncate">{{ $lbl }}</span>
                        @if($badge)
                            <span class="px-2 py-0.5 text-[10px] font-mono font-medium rounded-md bg-slate-100 text-slate-500 group-hover:bg-blue-100 group-hover:text-blue-700 transition shrink-0">
                                {{ $badge }}
                            </span>
                        @endif
                    </div>
                    <svg x-show="selectedId == '{{ $val }}'" class="w-4 h-4 text-[#2b4bab] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            @endforeach

            @if($addLainnya)
                <!-- Option: Lainnya -->
                <div @click="selectedId = 'lainnya'; selectedText = '{{ addslashes($lainnyaLabel) }}'; open = false;"
                     class="px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#2b4bab] transition flex items-center justify-between cursor-pointer border-t border-slate-100 mt-1 pt-2">
                    <span class="truncate">{{ $lainnyaLabel }}</span>
                    <svg x-show="selectedId == 'lainnya'" class="w-4 h-4 text-[#2b4bab] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            @endif
        </div>
    </div>
</div>
