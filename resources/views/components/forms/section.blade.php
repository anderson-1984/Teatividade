@props(['title', 'subtitle' => null, 'icon' => null])

<div {{ $attributes->merge(['class' => 'card mb-4 shadow-sm border-0']) }}>
    <div class="card-header bg-white border-0 pb-0">
        <div class="d-flex align-items-center">
            @if ($icon)
                <div class="d-flex align-items-center justify-content-center rounded-circle mr-3"
                    style="width: 36px; height: 36px; background-color: #e6f7f9;">
                    <i class="{{ $icon }}" style="color: #048ca0;"></i>
                </div>
            @endif

            <div class="d-flex flex-column">
                <span class="font-weight-semibold text-dark">
                    {{ $title }}
                </span>

                @if ($subtitle)
                    <small class="text-muted">
                        {{ $subtitle }}
                    </small>
                @endif
            </div>
        </div>
    </div>

    <div class="card-body pt-3">
        {{ $slot }}
    </div>
</div>
