<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Események</h3>
                    
                    @if($events->count() > 0)
                        <table class="table-auto w-full border-collapse border border-gray-300">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2">ID</th>
                                    <th class="border border-gray-300 px-4 py-2">Név</th>
                                    <th class="border border-gray-300 px-4 py-2">Dátum</th>
                                    <th class="border border-gray-300 px-4 py-2">Helyszín</th>
                                    <th class="border border-gray-300 px-4 py-2">Max. résztvevők</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($events as $event)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">{{ $event->id }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $event->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $event->date->format('Y-m-d H:i') }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $event->location }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $event->max_attendees }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-600">Nincs még esemény az adatbázisban.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
