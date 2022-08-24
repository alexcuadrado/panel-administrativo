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
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
