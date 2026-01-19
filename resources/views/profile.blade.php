@extends('layouts.app')
@section('title', ' الملف الشخصي ')

@section('content')
    <div class="row justify-content-center text-right">

        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="text-center">
                    <img src="{{ asset(Auth::user()->image) }}" alt="profile" width="82px" height="82px">
                    <h3 class="mt-4 fw-bold">{{ Auth::user()->name }}</h3>
                </div>

                <div class="card-body">
                    <form action="/profile" method="POST" enctype="multipart/form-data" >
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="name" class="form-label">الاسم</label>
                            <input type="text" name="name" id="name" class="form-control" @error('name') is-invalid @enderror autocomplete="name"
                                autofocus value="{{ Auth::user()->name }}">
                            @error('name')
                                <div class="text-danger mt-1">{{ $message }}</div>    
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="text" name="email" id="email" class="form-control" autocomplete="email"
                                autofocus value="{{ Auth::user()->email }}">
                            @error('email')
                                <div class="text-danger mt-1">{{ $message }}</div>    
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <input type="password" name="password" id="password" class="form-control" @error('password') is-invalid @enderror autocomplete="password"
                                autofocus value="{{ Auth::user()->password }}">
                                  @error('password')
                                <div class="text-danger mt-1">{{ $message }}</div>    
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">تاكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" autocomplete="password_confirmation" autofocus value="{{ Auth::user()->password }}">
                                  @error('password_confirmation')
                                <div class="text-danger mt-1">{{ $message }}</div>    
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="image">تعديل صورة الملف الشخصي</label>
                            <div class="custom-file">
                                <input type="file" name="image" id="image" class="custom-file-input">
                                <label for="image" id="image-label" class="custom-file-label text-left"
                                    data-browse="استعرض"></label>
                              @error('image')
                                <div class="text-danger mt-1">{{ $message }}</div>    
                            @enderror

                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">تحديث</button>
                            <button type="submit" class="btn btn-secondary" form="logout">تسجيل الخروج</button>
                        </div>

                    </form>
                    <form action="/logout" method="POST" id="logout" enctype="multipart/form-data">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>

        document.getElementById('image').addEventListener('change', function (e) {
            var fileName = e.target.files[0].name;
            document.getElementById('image-label').innerText = fileName;
        });

    </script>

@endsection
