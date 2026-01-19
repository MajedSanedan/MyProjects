@extends('layouts.app')
@section('title','إنشاء مشروع جديد')

@section('content' )
    <div class="container col-xl-6 col-lg-8 col-md-10 col-12" dir="rtl">
        <h1>إنشاء مشروع جديد</h1>
        <form action="/projects" method="POST">
            @csrf
           @include('projects.form')
            <button type="submit" class="btn btn-primary">حفظ المشروع</button>
            <a href="/projects" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection