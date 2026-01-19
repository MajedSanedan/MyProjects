@extends('layouts.app')
@section('title',' تعديل المشروع ')

@section('content' )
    <div class="container col-xl-6 col-lg-8 col-md-10 col-12" dir="rtl">
        <h1> تعديل المشروع</h1>
        <form action="/projects/{{$project->id}}" method="POST">
            @csrf
            @method('PATCH')
           @include('projects.form')
            <button type="submit" class="btn btn-primary">تعديل المشروع</button>
            <a href="/projects/{{$project->id}}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection