<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        @if ($error = session()->get('error'))
            <div class="mx-auto mb-2 max-w-screen-2xl sm:px-6 lg:px-8">
                <div class="relative rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700"
                    role="error">
                    <strong class="font-bold">{{ $error['message'] }}</strong>
                </div>
            </div>
        @endif
        <div class="mx-auto max-w-screen-2xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-white p-6">

                    {{-- a
                    _  _ ____ _  _ ___  ____ ____    _   _    ___ ____ ____ ___  ____  _ ____
                    |\ | |  | |\/| |__] |__/ |___     \_/      |  |__/ |__| |__] |__|  | |  |
                    | \| |__| |  | |__] |  \ |___      |       |  |  \ |  | |__] |  | _| |__| --}}
                    <div
                        class="pb-7 text-3xl font-semibold leading-tight text-gray-800">
                        <p>
                            {{ auth()->user()->firstname }}
                            {{ auth()->user()->lastname }},
                            {{ auth()->user()->job }}
                        </p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">

                        {{-- a
                         .o88b.  .d88b.  db      db    db .88b  d88. d8b   db  .d8b.        db
                        d8P  Y8 .8P  Y8. 88      88    88 88'YbdP`88 888o  88 d8' `8b      o88
                        8P      88    88 88      88    88 88  88  88 88V8o 88 88ooo88       88
                        8b      88    88 88      88    88 88  88  88 88 V8o88 88~~~88       88
                        Y8b  d8 `8b  d8' 88booo. 88b  d88 88  88  88 88  V888 88   88       88
                         `Y88P'  `Y88P'  Y88888P ~Y8888P' YP  YP  YP VP   V8P YP   YP       VP --}}

                        <div>
                            {{-- a
                            ___  _ _  _ ____ ____ ____
                            |  \ | |\ | |___ |__/ |  |
                            |__/ | | \| |___ |  \ |__| --}}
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

                            {{-- a
                             _ _  _ _  _ ____ _  _ ___ ____ ____ _ ____
                            | |\ | |  | |___ |\ |  |  |__| |__/ | |  |
                            | | \|  \/  |___ | \|  |  |  | |  \ | |__| --}}
                            <div class="mb-3">
                                <p
                                    class="mb-1 text-lg font-semibold leading-tight text-gray-800">
                                    Inventario:</p>
                                <ul class="ml-5 list-disc">
                                    @foreach (json_decode(auth()->user()->inventory) as $item => $quantity)
                                        <li>
                                            {{ $item }} x
                                            {{ $quantity }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- a
                            ____ ____ _  _ ____ ____
                            |__| |__/ |\/| |__| [__
                            |  | |  \ |  | |  | ___] --}}
                            <div class="mb-3">
                                <p
                                    class="mb-2 text-lg font-semibold leading-tight text-gray-800">
                                    Herramientas:</p>
                                {{-- {{ dd(json_decode(auth()->user()->loadout)) }} --}}
                                <ul class="ml-5 list-disc">
                                    @foreach (json_decode(auth()->user()->loadout) as $key => $value)
                                        <li>
                                            {{ $key }} x
                                            {{ $value->ammo }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- a
                            _    _ ____ ____ _  _ ____ _ ____ ____
                            |    | |    |___ |\ | |    | |__| [__
                            |___ | |___ |___ | \| |___ | |  | ___] --}}
                            <div class="mb-3">
                                <p
                                    class="mb-2 text-lg font-semibold leading-tight text-gray-800">
                                    Licencias:</p>
                                <ul class="ml-5 list-disc">
                                    @foreach (auth()->user()->licenses()->get() as $license)
                                        <li>
                                            {{ $license->name->label }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            {{-- a
                            ___  ____ _  _ ____ ____ _ ____ _  _ ____ ____
                            |  \ |  | |\ | |__| |    | |  | |\ | |___ [__
                            |__/ |__| | \| |  | |___ | |__| | \| |___ ___] --}}
                            <div class="mb-3">
                                <p
                                    class="mb-2 text-lg font-semibold leading-tight text-gray-800">
                                    Donaciones:</p>
                                @if (auth()->user()->StatusDonador)
                                    <ul class="ml-5 list-disc">
                                        @foreach (json_decode(auth()->user()->StatusDonador) as $donacion => $fecha)
                                            @php
                                                if (substr($fecha, -1) == '/') {
                                                    $fecha = substr($fecha, 0, -1);
                                                }
                                            @endphp
                                            <li>
                                                {{ $donacion }} hasta
                                                {{ $fecha }}
                                                @if ($fecha != 'PERMANENTE')
                                                    {{ \Carbon\Carbon::createFromFormat('d/m/Y', $fecha)->diffForHumans(['parts' => 3, 'short' => 'true']) }}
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

                        {{-- a
                         .o88b.  .d88b.  db      db    db .88b  d88. d8b   db  .d8b.       .d888b.
                        d8P  Y8 .8P  Y8. 88      88    88 88'YbdP`88 888o  88 d8' `8b      VP  `8D
                        8P      88    88 88      88    88 88  88  88 88V8o 88 88ooo88         odD'
                        8b      88    88 88      88    88 88  88  88 88 V8o88 88~~~88       .88'
                        Y8b  d8 `8b  d8' 88booo. 88b  d88 88  88  88 88  V888 88   88      j88.
                         `Y88P'  `Y88P'  Y88888P ~Y8888P' YP  YP  YP VP   V8P YP   YP      888888D --}}

                        {{-- a
                        _  _ ____ _  _ _ ____ _  _ _    ____ ____
                        |  | |___ |__| | |    |  | |    |  | [__
                         \/  |___ |  | | |___ |__| |___ |__| ___] --}}
                        <div class="text-center">
                            <p
                                class="mb-2 text-lg font-semibold leading-tight text-gray-800">
                                Vehiculos
                            </p>
                            <div class="flex justify-center">
                                <table
                                    class="border-spacing-2 table-fixed border-separate border border-slate-400 text-lg">
                                    <thead>
                                        <tr>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Matricula</th>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Tipo</th>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Garaje</th>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Seguro</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (auth()->user()->vehicles as $vehicle)
                                            <tr>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    {{ $vehicle->plate }}</td>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    {{ $vehicle->type }}</td>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    {{ $vehicle->garage }}</td>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    {{ $vehicle->seguro ?? 'Sin seguro' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- a
                         .o88b.  .d88b.  db      db    db .88b  d88. d8b   db  .d8b.       d8888b.
                        d8P  Y8 .8P  Y8. 88      88    88 88'YbdP`88 888o  88 d8' `8b      VP  `8D
                        8P      88    88 88      88    88 88  88  88 88V8o 88 88ooo88        oooY'
                        8b      88    88 88      88    88 88  88  88 88 V8o88 88~~~88        ~~~b.
                        Y8b  d8 `8b  d8' 88booo. 88b  d88 88  88  88 88  V888 88   88      db   8D
                         `Y88P'  `Y88P'  Y88888P ~Y8888P' YP  YP  YP VP   V8P YP   YP      Y8888P' --}}

                        <div class="text-center">
                            <p
                                class="mb-2 text-lg font-semibold leading-tight text-gray-800">
                                Facturas</p>
                            <div class="flex justify-center">
                                <table
                                    class="border-spacing-2 table-fixed border-separate border border-slate-400 text-lg">
                                    <thead>
                                        <tr>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Empresa</th>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Empleado</th>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Precio</th>
                                            <th
                                                class="border border-slate-300 px-2">
                                                Pagar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (collect(auth()->user()->billings)->reverse() as $billing)
                                            <tr>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    {{ $billing->label }}</td>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    {{ $billing->billSender->nombresteam ?? $billing->sender }}
                                                </td>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    {{ $billing->amount }}</td>
                                                <td
                                                    class="border border-slate-300 px-2 text-center">
                                                    <form method="POST"
                                                        action="{{ route('billings.destroy', $billing->id) }}"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        @method('DELETE')
                                                        <x-button
                                                            type="submit">Pagar
                                                        </x-button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
