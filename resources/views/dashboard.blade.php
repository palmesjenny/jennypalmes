
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CaterPro Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-white hidden md:block">

        <div class="p-6 border-b border-gray-700">
            <h1 class="text-2xl font-bold text-orange-400">🍽️ CaterPro</h1>
            <p class="text-gray-400 text-xs mt-2">Catering Management System</p>
        </div>

        <nav class="p-4 space-y-3">
            <a href="/dashboard" class="block p-3 bg-orange-500 rounded-lg">
                📊 Dashboard
            </a>

            <a href="/catering-events" class="block p-3 hover:bg-slate-700 rounded-lg">
                📅 Catering Events
            </a>

            <a href="/menu-packages" class="block p-3 hover:bg-slate-700 rounded-lg">
                🍽️ Menu Packages
            </a>

            <a href="/clients" class="block p-3 hover:bg-slate-700 rounded-lg">
                👥 Clients
            </a>

            <a href="/venues" class="block p-3 hover:bg-slate-700 rounded-lg">
                📍 Venues
            </a>

            <a href="/reports" class="block p-3 hover:bg-slate-700 rounded-lg">
                📈 Reports
            </a>
        </nav>

        <div class="p-5 mt-10 border-t border-gray-700">
            <p class="font-semibold">Administrator</p>
            <p class="text-xs text-gray-400">Catering Manager</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1">

        <!-- HEADER -->
        <header class="bg-white shadow p-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                <p class="text-gray-500 text-sm">Welcome to CaterPro Management System</p>
            </div>

            <div class="bg-orange-100 text-orange-600 rounded-full w-11 h-11 flex items-center justify-center font-bold">
                A
            </div>
        </header>


        <div class="p-6">

            <!-- OVERVIEW -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold">Business Overview</h2>
                    <p class="text-gray-500 text-sm">Monitor your catering business.</p>
                </div>

                <a href="{{ url('/catering-events/create') }}"
                   class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-lg">
                    + Add New Event
                </a>
            </div>


            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Total Events</p>
                    <h2 class="text-3xl font-bold mt-3">
                        {{ $totalEvents }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-2">Catering bookings</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Total Clients</p>
                    <h2 class="text-3xl font-bold mt-3">
                        {{ $totalClients }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-2">Registered clients</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Menu Packages</p>
                    <h2 class="text-3xl font-bold mt-3">
                        {{ $totalPackages }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-2">Available packages</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <p class="text-gray-500">Total Revenue</p>
                    <h2 class="text-3xl font-bold mt-3">
                        ₱{{ number_format($totalRevenue, 2) }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-2">Event costs</p>
                </div>

            </div>

            <section class="bg-white p-6 rounded-xl shadow mb-8">
                <div class="flex justify-between mb-5">
                    <div>
                        <h2 class="text-xl font-bold">Upcoming Staffing Dispatch</h2>
                        <p class="text-gray-500 text-sm">Upcoming bookings and their minimum waiter requirements</p>
                    </div>
                    <span class="text-sm text-gray-500">1 waiter per {{ \App\Models\CateringEvent::GUESTS_PER_WAITER }} guests</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-600">
                            <tr>
                                <th class="p-3">Booking</th>
                                <th class="p-3">Event</th>
                                <th class="p-3">Venue</th>
                                <th class="p-3">Guests</th>
                                <th class="p-3">Menu Package</th>
                                <th class="p-3">Waiters Assigned / Required</th>
                                <th class="p-3">Dispatch</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingEvents as $event)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 font-semibold">{{ $event->booking_id }}</td>
                                    <td class="p-3">{{ $event->event_date->format('M d, Y') }}</td>
                                    <td class="p-3">{{ $event->venue->venue_address }}</td>
                                    <td class="p-3">{{ number_format($event->guest_count) }}</td>
                                    <td class="p-3">{{ $event->menuPackage->menu_package_name }}</td>
                                    <td class="p-3">
                                        {{ $event->extra_waiter_count }} / {{ $event->minimumWaitersRequired() }}
                                    </td>
                                    <td class="p-3">
                                        @if($event->extra_waiter_count >= $event->minimumWaitersRequired())
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">Ready</span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-red-700">Needs staff</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-5 text-center text-gray-400">
                                        No upcoming catering events.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>


            <!-- RECENT EVENTS -->
            <div class="bg-white p-6 rounded-xl shadow mb-8">

                <div class="flex justify-between mb-5">
                    <div>
                        <h2 class="text-xl font-bold">Recent Catering Events</h2>
                        <p class="text-gray-500 text-sm">Latest event bookings</p>
                    </div>

                    <a href="{{ url('/catering-events') }}"
                       class="text-orange-500 font-semibold">
                        View All →
                    </a>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-100 text-gray-600">
                            <tr>
                                <th class="p-3">Booking ID</th>
                                <th class="p-3">Client</th>
                                <th class="p-3">Event Date</th>
                                <th class="p-3">Guests</th>
                                <th class="p-3">Package</th>
                                <th class="p-3">Total Cost</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse(($recentEvents ?? collect()) as $event)

                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 font-semibold">
                                        {{ $event->booking_id }}
                                    </td>

                                    <td class="p-3">
                                        {{ $event->client->client_name ?? 'N/A' }}
                                    </td>

                                    <td class="p-3">
                                        {{ $event->event_date }}
                                    </td>

                                    <td class="p-3">
                                        {{ $event->guest_count }}
                                    </td>

                                    <td class="p-3">
                                        {{ $event->menuPackage->menu_package_name ?? 'N/A' }}
                                    </td>

                                    <td class="p-3 font-semibold text-green-600">
                                        ₱{{ number_format($event->total_event_cost, 2) }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-5 text-center text-gray-400">
                                        No catering events found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- MENU PACKAGES AND STAFFING -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white p-6 rounded-xl shadow">

                    <h2 class="text-xl font-bold mb-4">🍽️ Menu Packages</h2>

                    @forelse(($packages ?? collect()) as $package)

                        <div class="border-b py-4 flex justify-between items-center">
                            <div>
                                <h3 class="font-semibold">
                                    {{ $package->menu_package_name }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    Catering menu package
                                </p>
                            </div>

                            <span class="text-orange-500 font-bold">
                                ₱{{ number_format($package->per_head_cost, 2) }}
                            </span>
                        </div>

                    @empty

                        <p class="text-gray-400 text-sm">
                            No menu packages available.
                        </p>

                    @endforelse

                    <a href="{{ url('/menu-packages') }}"
                       class="block text-orange-500 font-semibold mt-5">
                        Manage Packages →
                    </a>

                </div>


                <div class="bg-slate-900 text-white p-6 rounded-xl shadow">

                    <h2 class="text-xl font-bold mb-4">
                        🧑‍🍳 Staffing Dispatch
                    </h2>

                    <p class="text-gray-300 text-sm">
                        Minimum waiter staffing requirement
                    </p>

                    <div class="bg-orange-500 rounded-lg p-5 mt-5 text-center">
                        <h2 class="text-4xl font-bold">1 : 20</h2>
                        <p class="text-sm mt-2">One waiter for every 20 guests</p>
                    </div>

                    <div class="bg-slate-800 rounded-lg p-4 mt-5">
                        <p class="font-semibold">Staffing Example</p>
                        <p class="text-gray-300 text-sm mt-2">
                            20 guests = 1 waiter
                        </p>
                        <p class="text-gray-300 text-sm">
                            40 guests = 2 waiters
                        </p>
                        <p class="text-gray-300 text-sm">
                            60 guests = 3 waiters
                        </p>
                        <p class="text-gray-300 text-sm">
                            100 guests = 5 waiters
                        </p>
                    </div>

                </div>

            </div>


            <footer class="text-center text-gray-400 text-sm mt-8">
                © 2026 CaterPro | Catering Management System
            </footer>

        </div>

    </main>

</div>

</body>
</html>
