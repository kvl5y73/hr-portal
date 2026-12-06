<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Employee Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

<div class="max-w-6xl mx-auto px-6 py-10">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Employee Dashboard
            </h1>

            <p class="text-gray-500 mt-1">
                Welcome, {{ auth()->user()->name }}
            </p>
        </div>


        <div class="flex gap-3">

            <a
                href="{{ route('leave.create') }}"
                class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700"
            >
                + Request Leave
            </a>


            <form
                method="POST"
                action="{{ route('logout') }}"
            >
                @csrf

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700"
                >
                    Logout
                </button>

            </form>

        </div>

    </div>


    {{-- Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        {{-- Pending --}}
        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">
                Pending Requests
            </p>

            <p class="text-3xl font-bold text-yellow-600 mt-2">
                {{ $pendingCount }}
            </p>

        </div>


        {{-- Approved --}}
        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">
                Approved Requests
            </p>

            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ $approvedCount }}
            </p>

        </div>


        {{-- Rejected --}}
        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">
                Rejected Requests
            </p>

            <p class="text-3xl font-bold text-red-600 mt-2">
                {{ $rejectedCount }}
            </p>

        </div>

    </div>


    {{-- Requests --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="flex items-center justify-between border-b p-6">

            <div>

                <h2 class="text-xl font-bold text-gray-900">
                    My Recent Requests
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Your holiday and day-off requests.
                </p>

            </div>


            <a
                href="{{ route('leave.index') }}"
                class="text-blue-600 font-semibold hover:underline"
            >
                View all
            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left p-4">
                            Type
                        </th>

                        <th class="text-left p-4">
                            Start
                        </th>

                        <th class="text-left p-4">
                            End
                        </th>

                        <th class="text-left p-4">
                            Status
                        </th>

                        <th class="text-left p-4">
                            Reason
                        </th>

                    </tr>

                </thead>


                <tbody>

                @forelse ($requests as $leaveRequest)

                    <tr class="border-t">

                        <td class="p-4">

                            {{ $leaveRequest->type === 'holiday'
                                ? 'Holiday'
                                : 'Day Off'
                            }}

                        </td>


                        <td class="p-4">

                            {{ $leaveRequest->start_date->format('d M Y') }}

                        </td>


                        <td class="p-4">

                            {{ $leaveRequest->end_date->format('d M Y') }}

                        </td>


                        <td class="p-4">

                            @if ($leaveRequest->status === 'approved')

                                <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                                    Approved
                                </span>

                            @elseif ($leaveRequest->status === 'rejected')

                                <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">
                                    Rejected
                                </span>

                            @else

                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-700">
                                    Pending
                                </span>

                            @endif

                        </td>


                        <td class="p-4">

                            {{ $leaveRequest->reason ?? '—' }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="5"
                            class="p-10 text-center text-gray-500"
                        >

                            You haven't submitted any leave requests yet.

                            <div class="mt-4">

                                <a
                                    href="{{ route('leave.create') }}"
                                    class="text-blue-600 font-semibold hover:underline"
                                >
                                    Create your first request
                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>