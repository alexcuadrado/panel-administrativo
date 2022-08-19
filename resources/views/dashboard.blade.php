<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-white p-6">

                    {{-- Nombre y trabajo --}}
                    <div
                        class="pb-5 text-xl font-semibold leading-tight text-gray-800">
                        <p>
                            {{ auth()->user()->firstname }}
                            {{ auth()->user()->lastname }},
                            {{ auth()->user()->job }}
                        </p>
                    </div>

                    {{-- Dinero --}}
                    <div class="pb-3">
                        <p
                            class="text-lg font-semibold leading-tight text-gray-800">
                            Dinero:
                            {{ json_decode(auth()->user()->accounts)->money }}
                        </p>
                        <p
                            class="text-lg font-semibold leading-tight text-gray-800">
                            Dinero en el banco:
                            {{ json_decode(auth()->user()->accounts)->bank }}
                        </p>
                        @if ($black_money = json_decode(auth()->user()->accounts)->black_money)
                            <p>
                                Dinero n:
                                {{ $black_money }}
                            </p>
                        @endif
                    </div>

                    {{-- Inventario --}}
                    <div class="mb-3">
                        <p
                            class="mb-1 text-lg font-semibold leading-tight text-gray-800">
                            Inventario:</p>
                        <ul class="ml-5 list-disc">
                            @foreach (json_decode(auth()->user()->inventory) as $item => $quantity)
                                <li>
                                    {{ $item }} x {{ $quantity }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Armas --}}
                    <div class="mb-3">
                        <p
                            class="mb-2 text-lg font-semibold leading-tight text-gray-800">
                            Herramientas:</p>
                        {{-- {{ dd(json_decode(auth()->user()->loadout)) }} --}}
                        <ul class="ml-5 list-disc">
                            @foreach (json_decode(auth()->user()->loadout) as $key => $value)
                                <li>
                                    {{ $key }} x {{ $value->ammo }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Donaciones --}}
                    <div>
                        <p
                            class="mb-2 text-lg font-semibold leading-tight text-gray-800">
                            Donaciones:</p>
                        @if (auth()->user()->StatusDonador)
                            <ul class="ml-5 list-disc">
                                @foreach (json_decode(auth()->user()->StatusDonador) as $donacion => $fecha)
                                    <li>
                                        {{ $donacion }} hasta
                                        {{ $fecha }}
                                        @if ($fecha != 'PERMANENTE')
                                             - {{ \Carbon\Carbon::createFromFormat('d/m/Y', $fecha)->diffForHumans(['parts' => 3, 'short' => 'true']) }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="ml-5">
                                <x-button>Donar</x-button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
