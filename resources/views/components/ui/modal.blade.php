@props(['show' => false, 'title' => '', 'size' => '', 'close' => 'closeModal'])

@if ($show)
    <div class="cb-modal-backdrop" wire:click.self="{{ $close }}" wire:keydown.escape.window="{{ $close }}">
        <div class="modal d-block position-static" tabindex="-1" role="dialog" aria-modal="true" wire:click.self="{{ $close }}">
            <div class="modal-dialog modal-dialog-centered {{ $size }}">
                <div class="modal-content shadow-lg">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold mb-0">{{ $title }}</h5>
                        <button type="button" class="btn-close" wire:click="{{ $close }}" aria-label="ปิด"></button>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
@endif
