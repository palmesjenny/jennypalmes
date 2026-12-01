import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { CalendarDays, Package, PhilippinePeso, Users } from 'lucide-react';

interface RecentEvent {
    booking_id: string;
    event_date: string;
    guest_count: number;
    total_event_cost: number | string;
    client?: { client_name: string } | null;
    menuPackage?: { menu_package_name: string } | null;
}

interface MenuPackage {
    package_id: number;
    menu_package_name: string;
    per_head_cost: number | string;
}

interface DashboardProps {
    totalEvents?: number;
    totalClients?: number;
    totalPackages?: number;
    totalRevenue?: number | string;
    recentEvents?: RecentEvent[];
    packages?: MenuPackage[];
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const formatCurrency = (value: number | string | undefined) =>
    new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        maximumFractionDigits: 2,
    }).format(Number(value ?? 0));

export default function Dashboard({
    totalEvents = 0,
    totalClients = 0,
    totalPackages = 0,
    totalRevenue = 0,
    recentEvents = [],
    packages = [],
}: DashboardProps) {
    const stats = [
        { label: 'Total Events', value: totalEvents, detail: 'Catering bookings', icon: CalendarDays },
        { label: 'Total Clients', value: totalClients, detail: 'Registered clients', icon: Users },
        { label: 'Menu Packages', value: totalPackages, detail: 'Available packages', icon: Package },
        { label: 'Total Revenue', value: formatCurrency(totalRevenue), detail: 'Event costs', icon: PhilippinePeso },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex flex-1 flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 className="text-2xl font-bold">Business Overview</h1>
                        <p className="text-muted-foreground text-sm">Monitor your catering business.</p>
                    </div>
                    <Link
                        href="/catering-events/create"
                        className="inline-flex items-center justify-center rounded-lg bg-orange-500 px-5 py-3 font-semibold text-white hover:bg-orange-600"
                    >
                        + Add New Event
                    </Link>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {stats.map((stat) => (
                        <div key={stat.label} className="bg-card rounded-xl border p-5 shadow-sm">
                            <div className="flex items-start justify-between">
                                <div>
                                    <p className="text-muted-foreground text-sm">{stat.label}</p>
                                    <p className="mt-2 text-3xl font-bold">{stat.value}</p>
                                </div>
                                <stat.icon className="size-5 text-orange-500" />
                            </div>
                            <p className="text-muted-foreground mt-2 text-xs">{stat.detail}</p>
                        </div>
                    ))}
                </div>

                <div className="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(280px,1fr)]">
                    <div className="bg-card overflow-hidden rounded-xl border shadow-sm">
                        <div className="flex items-center justify-between border-b p-5">
                            <div>
                                <h2 className="text-lg font-bold">Recent Catering Events</h2>
                                <p className="text-muted-foreground text-sm">Latest event bookings</p>
                            </div>
                            <Link href="/catering-events" className="font-semibold text-orange-500">
                                View All
                            </Link>
                        </div>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-muted/60 text-muted-foreground">
                                    <tr>
                                        <th className="p-3">Booking ID</th>
                                        <th className="p-3">Client</th>
                                        <th className="p-3">Event Date</th>
                                        <th className="p-3">Guests</th>
                                        <th className="p-3">Package</th>
                                        <th className="p-3">Total Cost</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {recentEvents.map((event) => (
                                        <tr key={event.booking_id} className="border-t">
                                            <td className="p-3 font-semibold">{event.booking_id}</td>
                                            <td className="p-3">{event.client?.client_name ?? 'N/A'}</td>
                                            <td className="p-3">{event.event_date}</td>
                                            <td className="p-3">{event.guest_count}</td>
                                            <td className="p-3">{event.menuPackage?.menu_package_name ?? 'N/A'}</td>
                                            <td className="p-3 font-semibold text-green-600">{formatCurrency(event.total_event_cost)}</td>
                                        </tr>
                                    ))}
                                    {recentEvents.length === 0 && (
                                        <tr>
                                            <td colSpan={6} className="text-muted-foreground p-8 text-center">
                                                No catering events found.
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div className="bg-card rounded-xl border p-5 shadow-sm">
                        <h2 className="mb-4 text-lg font-bold">Menu Packages</h2>
                        <div className="divide-y">
                            {packages.map((item) => (
                                <div key={item.package_id} className="flex items-center justify-between gap-4 py-4">
                                    <p className="font-semibold">{item.menu_package_name}</p>
                                    <p className="font-bold whitespace-nowrap text-orange-500">{formatCurrency(item.per_head_cost)}</p>
                                </div>
                            ))}
                            {packages.length === 0 && <p className="text-muted-foreground py-4 text-sm">No menu packages available.</p>}
                        </div>
                        <Link href="/menu-packages" className="mt-4 block font-semibold text-orange-500">
                            Manage Packages
                        </Link>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
