@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto mt-10 px-4">
    <h1 class="text-3xl font-bold mb-6">Edit Task</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST" class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="title" class="block text-gray-700 font-semibold mb-2">Title</label>
            <input type="text" name="title" id="title" class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring focus:border-blue-300" value="{{ $task->title }}" required>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" id="description" rows="4" class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring focus:border-blue-300">{{ $task->description }}</textarea>
        </div>

        <button type="submit" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-600 transition duration-200">Update Task</button>
    </form>
</div>
@endsection