@php
    $blockStyles = [
        ['id' => 'block-1', 'title' => 'Featured Hero & Slider'],
        ['id' => 'block-2', 'title' => '4-Column Novel Grid'],
        ['id' => 'block-3', 'title' => 'Modern Story Cards'],
        ['id' => 'block-4', 'title' => 'Magazine Showcase'],
        ['id' => 'block-5', 'title' => 'Compact Carousel List'],
    ];
@endphp

<div class="category-block-options" x-data="{ selectedBlock: @js($selectedBlock) }">
    @foreach ($blockStyles as $block)
        <label class="category-block-option"
            title="{{ $block['title'] }}"
            :class="{ 'is-selected': selectedBlock === '{{ $block['id'] }}' }">
            <input
                type="radio"
                name="block_type"
                value="{{ $block['id'] }}"
                aria-label="{{ $block['id'] }}: {{ $block['title'] }}"
                x-model="selectedBlock"
                {{ $selectedBlock === $block['id'] ? 'checked' : '' }}
                required
            />
            <span class="category-block-option__name">{{ $block['id'] }} — {{ $block['title'] }}</span>

            <span class="category-block-preview category-block-preview--{{ $block['id'] }}" data-block-preview="{{ $block['id'] }}" aria-hidden="true">
                @switch($block['id'])
                    @case('block-1')
                        <span class="preview-panel"></span><span class="preview-panel"></span>
                        <span class="preview-line"></span><span class="preview-line"></span>
                        <span class="preview-line"></span><span class="preview-line"></span>
                        @break
                    @case('block-2')
                        <span class="preview-panel"></span><span class="preview-panel"></span>
                        <span class="preview-panel"></span><span class="preview-panel"></span>
                        <span class="preview-panel"></span><span class="preview-panel"></span>
                        @break
                    @case('block-3')
                        <span class="preview-panel"></span>
                        <span class="preview-line"></span><span class="preview-line"></span><span class="preview-line"></span>
                        @break
                    @case('block-4')
                        <span class="preview-panel"></span><span class="preview-panel"></span><span class="preview-panel"></span>
                        @break
                    @case('block-5')
                        <span class="preview-panel"></span>
                        <span class="preview-panel"></span><span class="preview-panel"></span><span class="preview-panel"></span>
                        @break
                @endswitch
            </span>
        </label>
    @endforeach
</div>
