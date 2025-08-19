@extends('layouts.app')

@section('title', 'My To-Do List')

@section('content')
    <!-- Form Tambah -->
    <form action="{{ route('tasks.store') }}" method="POST" class="d-flex mb-4">
        @csrf
        <input type="text" name="title" class="form-control me-2" placeholder="Tambah tugas baru...">
        <button class="btn btn-primary btn-rounded">+ Tambah</button>
    </form>

    <!-- Daftar Tugas -->
    <ul class="list-group">
        @forelse ($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center border-0 mb-2 shadow-sm rounded">
                <div class="d-flex align-items-center gap-3">
                    <!-- Tombol toggle selesai -->
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button class="btn btn-sm {{ $task->completed ? 'btn-success' : 'btn-outline-success' }} btn-rounded">
                            {{ $task->completed ? '✔' : '○' }}
                        </button>
                    </form>

                    <!-- Nama Tugas -->
                    <span class="{{ $task->completed ? 'task-done' : '' }}">
                        {{ $task->title }}
                    </span>
                </div>

                <!-- Tombol hapus -->
                <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm btn-rounded">Hapus</button>
                </form>
            </li>
        @empty
            <li class="list-group-item text-center text-muted">Belum ada tugas.</li>
        @endforelse
    </ul>
@endsection
