@php
    $isFrozen = isset($competition) && $competition->isFrozen();
    $defaultRows = [
        ['position' => 1, 'title' => '1st Prize', 'amount' => '0'],
        ['position' => 2, 'title' => '2nd Prize', 'amount' => '0'],
        ['position' => 3, 'title' => '3rd Prize', 'amount' => '0'],
    ];

    if (old('prizes')) {
        $prizeRows = array_values(old('prizes'));
    } elseif (isset($competition) && $competition->prizes && $competition->prizes->isNotEmpty()) {
        $prizeRows = $competition->prizes->map(fn ($p) => [
            'position' => $p->position,
            'title' => $p->title,
            'amount' => $p->amount,
        ])->values()->all();
    } elseif (isset($competition)) {
        $prizeRows = [];
    } else {
        $prizeRows = $defaultRows;
    }

    $selectedCurrency = old('prize_currency', isset($competition) ? $competition->prizeCurrency() : 'INR');
@endphp

<div class="rounded-lg border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-800/50">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white">Prize Positions</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                @if ($isFrozen)
                    Competition rankings are frozen. Prize configuration is locked.
                @else
                    Configure unlimited prize positions (minimum 1). Winner limit equals the number of configured positions.
                @endif
            </p>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                Total Prize Pool: <span id="live-prize-total" class="text-brand-600 dark:text-brand-400">0</span>
            </div>
            @if (! $isFrozen)
                <select name="prize_currency" id="prize-currency-select" class="rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    @foreach (['INR', 'USD', 'EUR', 'GBP'] as $curr)
                        <option value="{{ $curr }}" @selected($selectedCurrency === $curr)>{{ $curr }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="addPrizeRow()" class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                    + Add Prize
                </button>
            @endif
        </div>
    </div>

    <x-field-error field="prizes" />

    @if ($isFrozen)
        @if (count($prizeRows) > 0)
            <div class="space-y-2">
                @foreach ($prizeRows as $pRow)
                    <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                        <span class="font-semibold text-gray-800 dark:text-white">#{{ $pRow['position'] }} — {{ $pRow['title'] }}</span>
                        <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ \App\Models\CompetitionPrize::formatCurrencyAmount((float) $pRow['amount'], $selectedCurrency) }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-xs text-gray-500 dark:text-gray-400">
                Legacy frozen competition prize pool: <strong>{{ $competition->formattedPrizePool() }}</strong>
            </div>
        @endif
    @else
        <div id="prize-rows-container" class="space-y-2.5">
            @foreach ($prizeRows as $idx => $pRow)
                <div class="prize-row grid grid-cols-1 gap-2 rounded-lg border border-gray-200 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-900 sm:grid-cols-12 sm:items-end">
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-[11px] font-semibold text-gray-600 dark:text-gray-400">Rank *</label>
                        <x-field-error :field="'prizes.' . $idx . '.position'" />
                        <input type="number" name="prizes[{{ $idx }}][position]" value="{{ $pRow['position'] ?? ($idx + 1) }}" min="1" required
                            class="w-full rounded border border-gray-300 px-2.5 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    </div>
                    <div class="sm:col-span-5">
                        <label class="mb-1 block text-[11px] font-semibold text-gray-600 dark:text-gray-400">Prize Title *</label>
                        <x-field-error :field="'prizes.' . $idx . '.title'" />
                        <input type="text" name="prizes[{{ $idx }}][title]" value="{{ $pRow['title'] ?? '' }}" maxlength="120" required
                            class="w-full rounded border border-gray-300 px-2.5 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="mb-1 block text-[11px] font-semibold text-gray-600 dark:text-gray-400">Amount *</label>
                        <x-field-error :field="'prizes.' . $idx . '.amount'" />
                        <input type="number" step="0.01" min="0" name="prizes[{{ $idx }}][amount]" value="{{ $pRow['amount'] ?? 0 }}" required oninput="recalcPrizePool()"
                            class="prize-amount-input w-full rounded border border-gray-300 px-2.5 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="button" onclick="removePrizeRow(this)" class="rounded border border-red-300 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
    function recalcPrizePool() {
        const curr = document.getElementById('prize-currency-select')?.value || '{{ $selectedCurrency }}';
        const inputs = document.querySelectorAll('.prize-amount-input');
        let total = 0;
        if (inputs.length > 0) {
            inputs.forEach(function (inp) {
                const v = parseFloat(inp.value);
                if (!Number.isNaN(v) && v >= 0) total += v;
            });
        } else {
            total = {{ (float) (isset($competition) ? $competition->computedTotalPrizePool() : 0) }};
        }
        const label = document.getElementById('live-prize-total');
        if (label) {
            label.textContent = curr + ' ' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    }

    function addPrizeRow() {
        const container = document.getElementById('prize-rows-container');
        if (!container) return;
        const rows = container.querySelectorAll('.prize-row');
        const idx = rows.length;
        const nextPos = idx + 1;
        const div = document.createElement('div');
        div.className = 'prize-row grid grid-cols-1 gap-2 rounded-lg border border-gray-200 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-900 sm:grid-cols-12 sm:items-end';
        div.innerHTML = `
            <div class="sm:col-span-2">
                <label class="mb-1 block text-[11px] font-semibold text-gray-600 dark:text-gray-400">Rank *</label>
                <input type="number" name="prizes[${idx}][position]" value="${nextPos}" min="1" required class="w-full rounded border border-gray-300 px-2.5 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div class="sm:col-span-5">
                <label class="mb-1 block text-[11px] font-semibold text-gray-600 dark:text-gray-400">Prize Title *</label>
                <input type="text" name="prizes[${idx}][title]" value="Prize #${nextPos}" maxlength="120" required class="w-full rounded border border-gray-300 px-2.5 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div class="sm:col-span-3">
                <label class="mb-1 block text-[11px] font-semibold text-gray-600 dark:text-gray-400">Amount *</label>
                <input type="number" step="0.01" min="0" name="prizes[${idx}][amount]" value="0" required oninput="recalcPrizePool()" class="prize-amount-input w-full rounded border border-gray-300 px-2.5 py-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="button" onclick="removePrizeRow(this)" class="rounded border border-red-300 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400">Remove</button>
            </div>
        `;
        container.appendChild(div);
        recalcPrizePool();
    }

    function removePrizeRow(btn) {
        const container = document.getElementById('prize-rows-container');
        if (!container) return;
        const rows = container.querySelectorAll('.prize-row');
        if (rows.length <= 1) return;
        btn.closest('.prize-row')?.remove();
        container.querySelectorAll('.prize-row').forEach(function (row, idx) {
            const posInput = row.querySelector('input[name*="[position]"]');
            const titleInput = row.querySelector('input[name*="[title]"]');
            const amtInput = row.querySelector('input[name*="[amount]"]');
            if (posInput) posInput.name = `prizes[${idx}][position]`;
            if (titleInput) titleInput.name = `prizes[${idx}][title]`;
            if (amtInput) amtInput.name = `prizes[${idx}][amount]`;
        });
        recalcPrizePool();
    }

    document.addEventListener('DOMContentLoaded', function () {
        recalcPrizePool();
        const currSelect = document.getElementById('prize-currency-select');
        if (currSelect) currSelect.addEventListener('change', recalcPrizePool);
    });
</script>
