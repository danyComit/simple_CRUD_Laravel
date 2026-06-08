@extends('layouts.app')
@section('content')

<div class="max-w-2xl mx-auto mt-10 px-4">
<h1 class="text-3xl font-bold mt-4 mb-6">Tasks</h1>

@foreach($tasks as $task)
    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4 shadow-sm">
        <a href="{{ route('tasks.edit', $task) }}" class="text-blue-500 hover:text-blue-700 font-semibold">Edit</a>
        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="float-right">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
        </form>
        <h3 class="text-xl font-semibold">{{ $task->title }}</h3>

        <p>{{ $task->description }}</p>

        
    </div>
@endforeach
<div class="mt-6">
    <a href="{{ route('tasks.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg">Create New Task</a>
</div>
@endsection
