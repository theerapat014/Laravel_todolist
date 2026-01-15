@extends('template.default')

@section('title', 'TODO LIST')
@section('content')

    <form action="{{ url('/') }}" method="POST" class="mb-4">
        @csrf
        <div class="container mt-4 w-50 card p-4">
            <h1>TODO LIST</h1>
            <div class="input-group">
                <input type="text" name="task" class="form-control" placeholder="Enter a new task" required>
                <button class="btn btn-primary" type="submit">Add Task</button>
            </div>
        </div>
    </form>
