<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p class="text-lg font-medium">Welcome back, {{ Auth::user()->name }}!</p>

                    <h3 class="text-xl font-bold mt-6 mb-4 border-b pb-2">Session Details (Lab 13.2 Output)</h3>
                    
                    @php
                        // Retrieve the stored JSON string and decode it
                        $jsonString = session('user_details_json');
                        $jsonData = $jsonString ? json_decode($jsonString, true) : null;
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <h4 class="font-semibold text-lg mb-2">User and Login Stats</h4>
                            <ul class="list-disc ml-5 space-y-1 text-sm">
                                <li>
                                    **Username:** {{ session('username') }}
                                </li>
                                <li>
                                    **Role:** {{ session('role') }}
                                </li>
                                <li>
                                    **Login Counter:** <span class="font-bold text-indigo-400">{{ session('login_counter') }}</span>
                                </li>
                                <li>
                                    **Last Login Time (Previous):** {{ session('previous_login_time') }}
                                </li>
                            </ul>
                        </div>
                        
                        <div class="p-4 border rounded-lg dark:border-gray-700">
                            <h4 class="font-semibold text-lg mb-2">Decoded JSON Data</h4>
                            @if ($jsonData)
                                <ul class="list-disc ml-5 space-y-1 text-sm">
                                    <li>
                                        **Course:** {{ $jsonData['course'] }}
                                    </li>
                                    <li>
                                        **Semester:** {{ $jsonData['semester'] }}
                                    </li>
                                    <li>
                                        **Year:** {{ $jsonData['year'] }}
                                    </li>
                                </ul>
                            @else
                                <p class="text-red-500">JSON data not available in session.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>