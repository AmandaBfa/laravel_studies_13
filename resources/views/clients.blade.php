<x-layouts.main-layout>

    <div class="display-6 text-center">CLIENTES</div>

    <hr>

    <p>Lista de clientes</p>

    @foreach ($clients as $client)
        {{-- :client="$client" mesma coisa q o de baixo --}}
        {{-- <livewire:client-component :$client :key="$client['id']" /> --}}

        {{-- outra maneira, é uma das forma mais comum dos componentes livewire a serem apresentados --}}
        {{-- aqui esta definindo um component, passando uma variavel, e declarando um valor unico para cada interacao --}}
        @livewire('client-component', ['client' => $client], key($client['id']))
    @endforeach


</x-layouts.main-layout>
