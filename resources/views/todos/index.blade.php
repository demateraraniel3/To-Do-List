<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do Workspace</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        .input-dark {
            background-color: #687280;
            color: white;
        }

        .input-dark::placeholder {
            color: #D1D5DB;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

<div class="max-w-6xl mx-auto p-8 mt-10 bg-white rounded-lg shadow-sm min-h-[600px]">

    <!-- Header -->
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-bold text-blue-600">
                To-Do Workspace
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Manage your professional and personal daily tasks.
            </p>
        </div>

        <div class="flex items-center space-x-2 text-green-600 font-semibold text-sm tracking-wider uppercase">
            <span class="h-2.5 w-2.5 bg-green-500 rounded-full inline-block animate-pulse"></span>
            <span>{{ $pendingCount }} Pending Tasks</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-10">

        <!-- Add Task Form -->
        <div class="md:col-span-5 border-r border-gray-200 pr-8">

            <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                        Task Name
                    </label>

                    <input
                        type="text"
                        name="title"
                        placeholder="What needs to be done?"
                        required
                        class="w-full p-3 rounded-lg input-dark focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-inner"
                    >
                </div>

                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                            Priority
                        </label>

                        <select
                            name="priority"
                            required
                            class="w-full p-3 rounded-lg input-dark focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-inner"
                        >
                            <option value="Low">Low</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                            Due Date
                        </label>

                        <input
                            type="date"
                            name="due_date"
                            required
                            class="w-full p-3 rounded-lg input-dark focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-inner"
                        >
                    </div>

                </div>

                <button
                    type="submit"
                    class="w-full mt-2 bg-blue-600 hover:bg-blue-700 text-white font-medium p-3 rounded-lg transition duration-200 shadow-md"
                >
                    + Add Task
                </button>
            </form>

        </div>

        <!-- Task List -->
        <div class="md:col-span-7 space-y-4">

            @if($tasks->isEmpty())

                <div class="text-center py-12 text-gray-400">
                    <p class="text-lg">
                        No pending tasks! Slay your day.
                    </p>
                </div>

            @else

                @foreach($tasks as $task)

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100 hover:shadow-sm transition">

                        <div class="flex items-center space-x-4">

                            <form action="{{ route('tasks.complete', $task->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="h-6 w-6 rounded-full border-2 border-gray-300 hover:border-green-500 hover:bg-green-50 transition"
                                >
                                </button>
                            </form>

                            <div>

                                <p class="text-gray-800 font-medium text-base">
                                    {{ $task->title }}
                                </p>

                                <div class="flex items-center space-x-2 mt-2 text-xs">

                                    @if($task->priority == 'High')
                                        <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-semibold">
                                            {{ $task->priority }}
                                        </span>
                                    @elseif($task->priority == 'Medium')
                                        <span class="px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700 font-semibold">
                                            {{ $task->priority }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-semibold">
                                            {{ $task->priority }}
                                        </span>
                                    @endif

                                    <span class="text-gray-400 flex items-center space-x-1">
                                        <span>
                                            {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                        </span>
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            @endif

        </div>

    </div>

</div>

</body>
</html>