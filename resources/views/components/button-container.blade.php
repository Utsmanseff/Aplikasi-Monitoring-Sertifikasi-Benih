<div class="mt-2 flex gap-2">
    <a href="{{ $showUrl }}" target="_blank" class="text-primary-600 hover:text-primary-500">
        <x-heroicon-o-eye class="w-5 h-5 inline"/> Lihat
    </a>
    @if($showSetujui)
        <button wire:click="setujuiPermohonan({{ $permohonanId }})" class="text-success-600 hover:text-success-500">
            <x-heroicon-o-check-circle class="w-5 h-5 inline"/> Setujui
        </button>
    @endif
</div>