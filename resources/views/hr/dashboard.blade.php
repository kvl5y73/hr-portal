<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>HR Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

<div class="max-w-7xl mx-auto px-6 py-10">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-10">

        <div>

            <h1 class="text-3xl font-bold text-gray-900">
                HR Dashboard
            </h1>

            <p class="text-gray-500 mt-1">
                Welcome, {{ auth()->user()->name }}
            </p>

        </div>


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


    {{-- Success message --}}
    @if (session('success'))

        <div class="mb-6 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Errors --}}
    @if ($errors->any())

        <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">


        {{-- Employees --}}
        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">
                Employees
            </p>

            <p class="text-3xl font-bold mt-2">
                {{ $employeeCount }}
            </p>

        </div>


        {{-- Pending --}}
        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">
                Pending
            </p>

            <p class="text-3xl font-bold text-yellow-600 mt-2">
                {{ $pendingCount }}
            </p>

        </div>


        {{-- Approved --}}
        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">
                Approved
            </p>

            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ $approvedCount }}
            </p>

        </div>


        {{-- Rejected --}}
        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">
                Rejected
            </p>

            <p class="text-3xl font-bold text-red-600 mt-2">
                {{ $rejectedCount }}
            </p>

        </div>

    </div>


    {{-- Leave requests --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold">
                Employee Leave Requests
            </h2>

            <p class="text-gray-500 text-sm mt-1">
                Approve or reject employee holiday and day-off requests.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                <tr>

                    <th class="text-left p-4">
                        Employee
                    </th>

                    <th class="text-left p-4">
                        Type
                    </th>

                    <th class="text-left p-4">
                        Dates
                    </th>

                    <th class="text-left p-4">
                        Reason
                    </th>

                    <th class="text-left p-4">
                        Status
                    </th>

                    <th class="text-left p-4">
                        Actions
                    </th>

                </tr>

                </thead>


                <tbody>

                @forelse ($requests as $leaveRequest)

                    <tr class="border-t align-top">


                        {{-- Employee --}}
                        <td class="p-4">

                            <p class="font-semibold">
                                {{ $leaveRequest->user->name }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $leaveRequest->user->email }}
                            </p>

                        </td>


                        {{-- Type --}}
                        <td class="p-4">

                            @if ($leaveRequest->type === 'holiday')

                                Holiday

                            @else

                                Day Off

                            @endif

                        </td>


                        {{-- Dates --}}
                        <td class="p-4">

                            {{ $leaveRequest->start_date->format('d M Y') }}

                            <span class="text-gray-400">
                                →
                            </span>

                            {{ $leaveRequest->end_date->format('d M Y') }}

                        </td>


                        {{-- Reason --}}
                        <td class="p-4">

                            {{ $leaveRequest->reason ?? 'No reason provided' }}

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


                        {{-- Actions --}}
                        <td class="p-4 min-w-[260px]">

                            @if ($leaveRequest->status === 'pending')

                                <div class="space-y-4">


                                    {{-- APPROVE --}}
                                    <form
                                        method="POST"
                                        action="{{ route('hr.leave.approve', $leaveRequest) }}"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="w-full bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700"
                                        >
                                            Approve
                                        </button>

                                    </form>


                                    {{-- REJECT --}}
                                    <form
                                        method="POST"
                                        action="{{ route('hr.leave.reject', $leaveRequest) }}"
                                        class="space-y-2"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <textarea
                                            name="hr_comment"
                                            rows="3"
                                            placeholder="Reason for rejection..."
                                            class="w-full border border-gray-300 rounded-lg p-3"
                                        ></textarea>


                                        <button
                                            type="submit"
                                            class="w-full bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700"
                                        >
                                            Reject
                                        </button>

                                    </form>

                                </div>

                            @else

                                <p class="text-gray-500 font-semibold">
                                    Reviewed
                                </p>


                                @if ($leaveRequest->reviewer)

                                    <p class="text-sm text-gray-500 mt-2">
                                        By {{ $leaveRequest->reviewer->name }}
                                    </p>

                                @endif


                                @if ($leaveRequest->hr_comment)

                                    <div class="bg-gray-100 p-3 rounded-lg mt-3">

                                        <p class="text-xs text-gray-500 font-semibold">
                                            HR COMMENT
                                        </p>

                                        <p class="mt-1">
                                            {{ $leaveRequest->hr_comment }}
                                        </p>

                                    </div>

                                @endif

                            @endif

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="p-10 text-center text-gray-500"
                        >

                            No leave requests have been submitted.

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