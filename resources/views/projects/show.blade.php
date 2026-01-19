@extends('layouts.app')
@section('title', $project->title)

@section('content')
    <header>
        <div class="d-flex justify-content-between align-items-center mb-5" dir="rtl">
            <div class="h6 text-dark">
                <a href="/projects" class="text-decoration-none">المشاريع</a>/ {{ $project->title }}

            </div>
            <div>
                <a href="/projects/{{ $project->id }}/edit" class="btn btn-primary px-4">تعديل المشروع</a>
            </div>
        </div>
    </header>
    <section class="row text-end">
        <div class="col-lg-4">
            {{-- project details --}}
            <div class="card mb-4">
                <div class="card-body">
                    <div class="status mb-2">
                        @switch($project->status)
                            @case(1)
                                <span class="text-success">مكتمل</span>
                            @break

                            @case(2)
                                <span class="text-danger">ملغي</span>
                            @break

                            @default
                                <span class="text-warning">قيد الانجاز</span>
                        @endswitch
                    </div>
                    <h5 class="fw-bold card-title">
                        <a href="/projects/{{ $project->id }}" class="text-decoration-none">{{ $project->title }}</a>
                    </h5>
                    <div class="card-text mt-3">{{ $project->description }}</div>
                    @include('projects.footer')

                </div>

            </div>

            <div class="card">
                <div class="card-body">
                    <form action="/projects/{{ $project->id }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <select name="status" id="status" class="form-select mb-3" onchange="this.form.submit()">
                            <option value="0" {{ $project->status == 0 ? 'selected' : '' }}>قيد الانجاز</option>
                            <option value="1" {{ $project->status == 1 ? 'selected' : '' }}>مكتمل</option>
                            <option value="2" {{ $project->status == 2 ? 'selected' : '' }}>ملغي</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            {{-- project tasks --}}
            @foreach ($project->tasks as $task)
                <div class="card p-3 mb-3 d-flex flex-row align-items-center">
                    <div class="{{$task->done? 'checked text-muted': ''}}">
                        {{ $task->body }}
                    </div>
                    <div class="me-auto">
                        <form action="/projects/{{$project->id}}/tasks/{{$task->id}}" method="POST" >
                            @csrf
                            @method('PATCH')
                            <input type="checkbox" name="done" class="form-check-input" onchange="this.form.submit()"  {{$task->done? 'checked' : ''}}>
                        </form>
                    </div>

                </div>
            @endforeach

            <div class="card">
                <form action="/projects/{{ $project->id }}/tasks" method="POST" class="p-3 d-flex gap-2">
                    @csrf
                    <input type="text" name="body" class="form-control p-2 ml-2" placeholder="إضافة مهمة جديدة"
                        required>
                    <button type="submit" class="btn btn-primary">إضافة </button>
                </form>
            </div>
        </div>
    </section>
@endsection
