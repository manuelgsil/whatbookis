<div class="px-4 py-8 mx-auto {{ $estado === 'contexto' ? 'max-w-4xl' : 'max-w-2xl' }} transition-all duration-300">

    @if ($estado === 'configurando')
        @include('livewire.juego._configurando')
    @else
        @include('livewire.juego._partida')
    @endif

    @if (in_array($estado, ['victoria', 'derrota']))
        @include('livewire.juego._modal-resultado')
    @endif

</div>
