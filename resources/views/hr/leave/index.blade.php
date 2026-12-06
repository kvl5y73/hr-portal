<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>My Leave Requests</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

<div class="max-w-6xl mx-auto px-6 py-10">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">

        <div>

            <h1 class="text-3xl font-bold text-gray-900">
                My Leave Requests
            </h1>

            <p class="text-gray-500 mt-1">
                Welcome, {{ auth()->user()->name }}
            </p>

        </div>


        <div class="flex gap-3">

            <a
                href="{{ route('dashboard') }}"
                class="bg-gray-200 text-gray-800 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
            >
                Dashboard
            </a>

            <a
                href="{{ route('leave.create') }}"
                class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
            >
                + New Request
            </a>

        </div>

    </div>


    {{-- Success message --}}
    @if (session('success'))

        <div class="mb-6 bg-green-100 text-green-700 px-4 py-3 rounded-lg">

            {{ session('success') }}

        </div>

    @endif


    {{-- Requests table --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold text-gray-900">
                Request History
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                View the status of your holiday and day-off requests.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                <tr>

                    <th class="text-left p-4">
                        Type
                    </th>

                    <th class="text-left p-4">
                        Start Date
                    </th>

                    <th class="text-left p-4">
                        End Date
                    </th>

                    <th class="text-left p-4">
                        Reason
                    </th>

                    <th class="text-left p-4">
                        Status
                    </th>

                    <th class="text-left p-4">
                        HR Comment
                    </th>

                </tr>

                </thead>


                <tbody>

                @forelse ($requests as $leaveRequest)

                    <tr class="border-t">

                        {{-- Type --}}
                        <td class="p-4 font-semibold">

                            @if ($leaveRequest->type === 'holiday')

                                Holiday

                            @else

                                Day Off

                            @endif

                        </td>


                        {{-- Start --}}
                        <td class="p-4">

                            {{ $leaveRequest->start_date->format('d M Y') }}

                        </td>


                        {{-- End --}}
                        <td class="p-4">

                            {{ $leaveRequest->end_date->format('d M Y') }}

                        </td>


                        {{-- Reason --}}
                        <td class="p-4">

                            {{ $leaveRequest->reason ?? '—' }}

                        </td>


                        {{-- Status --}}
                        <td class="p-4">

                            @if ($leaveRequest->status === 'approved')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">
                                    Approved
                                </span>

                            @elseif ($leaveRequest->status === 'rejected')

                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full font-semibold">
                                    Rejected
                                </span>

                            @else

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full font-semibold">
                                    Pending
                                </span>

                            @endif

                        </td>


                        {{-- HR Comment --}}
                        <td class="p-4">

                            @if ($leaveRequest->hr_comment)

                                {{ $leaveRequest->hr_comment }}

                            @else

                                <span class="text-gray-400">
                                    —
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="p-10 text-center text-gray-500"
                        >

                            <p>
                                You haven't submitted any leave requests yet.
                            </p>

                            <a
                                href="{{ route('leave.create') }}"
                                class="inline-block mt-4 text-blue-600 font-semibold hover:underline"
                            >
                                Create your first request
                            </a>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- Logout --}}
    <div class="mt-8">

        <form
            method="POST"
            action="{{ route('logout') }}"
        >

            @csrf

            <button
                type="submit"
                class="bg-red-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-red-700"
            >
                Logout
            </button>

        </form>

    </div>

</div>

</body>

</html>