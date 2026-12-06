<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Request Leave</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

<div class="max-w-2xl mx-auto px-6 py-10">

    <div class="bg-white rounded-xl shadow p-8">

        <div class="mb-8">

            <h1 class="text-3xl font-bold text-gray-900">
                Request Holiday / Day Off
            </h1>

            <p class="text-gray-500 mt-2">
                Submit your leave request to HR.
            </p>

        </div>


        @if ($errors->any())

            <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">

                <ul class="list-disc ml-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            method="POST"
            action="{{ route('leave.store') }}"
            class="space-y-6"
        >

            @csrf


            {{-- Request type --}}
            <div>

                <label class="block font-semibold mb-2">
                    Request Type
                </label>

                <select
                    name="type"
                    class="w-full rounded-lg border border-gray-300 p-3"
                    required
                >

                    <option value="">
                        Select type
                    </option>

                    <option
                        value="holiday"
                        @selected(old('type') === 'holiday')
                    >
                        Holiday
                    </option>

                    <option
                        value="day_off"
                        @selected(old('type') === 'day_off')
                    >
                        Day Off
                    </option>

                </select>

            </div>


            {{-- Start date --}}
            <div>

                <label class="block font-semibold mb-2">
                    Start Date
                </label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ old('start_date') }}"
                    class="w-full rounded-lg border border-gray-300 p-3"
                    required
                >

            </div>


            {{-- End date --}}
            <div>

                <label class="block font-semibold mb-2">
                    End Date
                </label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ old('end_date') }}"
                    class="w-full rounded-lg border border-gray-300 p-3"
                    required
                >

            </div>


            {{-- Reason --}}
            <div>

                <label class="block font-semibold mb-2">
                    Reason
                </label>

                <textarea
                    name="reason"
                    rows="4"
                    class="w-full rounded-lg border border-gray-300 p-3"
                    placeholder="Explain your request..."
                >{{ old('reason') }}</textarea>

            </div>


            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-5 py-3 rounded-lg font-semibold hover:bg-blue-700"
                >
                    Send Request
                </button>

                <a
                    href="{{ route('leave.index') }}"
                    class="bg-gray-200 text-gray-800 px-5 py-3 rounded-lg font-semibold hover:bg-gray-300"
                >
                    My Requests
                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>