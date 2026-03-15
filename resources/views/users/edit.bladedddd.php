@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                <h3 class="text-center">
                    تعديل المستخدم 
                </h3>
                </div>

                <form action="{{ route('users.update', $user->id) }}" method="post">
                    @csrf
                    @METHOD('PUT')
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
                <input type="text" class="form-control" id="name" name="name" value="{{$user->name}}" placeholder="حسام احتاش">
                <label for="name">اسم المستخدم</label>
                </div>
                <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" name="email" value="{{$user->email}}" placeholder=" email@yefren.com">
                <label for="email"> البريد الاكتروني</label>
                </div>
                <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password"  placeholder="123456">
                <label for="password"> الرقم السري</label>
                </div>

                <div class="form-group">
                    <label for="roles">الادوار :</label>
                    @foreach($roles as $role)
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="roles[]" 
                         value="{{$role->name}}" {{$user->hasRole($role) ? "checked" : ""}}>
                        <label class="form-check-label" >{{$role->name}}</label>
                    </div>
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