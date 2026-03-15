@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                <h3 class="text-center">
                    اضافة دور جديدة
                </h3>
                </div>

                <form action="{{ route('roles.store') }}" method="post">
                    @csrf
                <div class="card-body">
                <div class="form-group">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        خطأ <br><br>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li> {{$error}} </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                <div class="form-floating mb-3">
                <input type="text" class="form-control" id="name" name="name" placeholder="مدير ادارة">
                <label for="name">اسم الدور</label>
                </div>

                <div class="form-group">
                    <label for="permissions">:</label>
                    @foreach($permissions as $permission)
                    <p>
                        <input type="checkbox" name="permissions[]" id="permission_{{$permission->id}}" value="{{$permission->id}}">
                        <label for="permission_{{$permission->id}}">{{$permission->name}}</label>
                    </p>
                    @endforeach
                </div>


                </div>
                <div class="card-footer">
                    <input type="submit" class="btn btn-primary" value="save">
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection