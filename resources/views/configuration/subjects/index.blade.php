@extends('layouts.app')
@section('title', 'Subjects')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title"><i class="fas fa-book"></i> Subjects</h5>
                    <a href="{{ route('subjects.create') }}" class="btn btn-primary-admin btn-sm text-white">
                        Add New Subject
                    </a>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Class</th>
                                    <th>Subject Code</th>
                                    <th>Subject Name</th>
                                    <th>Type</th>
                                    <th>Marks (F/T/I)</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subjects as $subject)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $subject->schoolClass->name ?? 'N/A' }}</td>
                                        <td>{{ $subject->subject_code ?? '-' }}</td>
                                        <td>{{ $subject->subject_name }}</td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $subject->type == 'compulsory' ? 'primary' : 'secondary' }}">
                                                {{ ucfirst($subject->type) }}
                                            </span>
                                        </td>
                                        <td>{{ $subject->full_marks }} / {{ $subject->theory_marks }} /
                                            {{ $subject->incourse_marks }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('subjects.edit', $subject->id) }}"
                                                class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i> Edit</a>
                                            <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST"
                                                class="d-inline-block"
                                                onsubmit="return confirm('Are you sure you want to delete this subject?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger text-white"><i
                                                        class="fas fa-trash"></i> Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No subjects found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
