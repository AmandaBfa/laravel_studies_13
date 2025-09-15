<x-layouts.main-layout>

    <div class="display-6 text-center">Livewire</div>

    <hr>

    {{-- <livewire:properties-component value3="Valor literal" :value4="$value4" /> --}}
    {{-- value3: uma string litera, não vem de uma variável PHP, é só o texto "Valor literal" --}}
    {{-- value 4: : (do Blade) indica que o valor deve ser interpretado como código PHP, não como string. Neste caso, é uma variável existente no Blade. Então o Livewire pega o conteúdo da variável e passa pro componente. --}}

    @livewire('form-component')

</x-layouts.main-layout>
