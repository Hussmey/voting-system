@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">
                        بيانات المستخدم
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="">اسم المستخدم :</label> {{$user->name}}
                    </div>
                    <div class="form-group">
                        <label for=""> البريد الالكتروني :</label> {{$user->email}}
                    </div>

                    <div class="form-group">
                        <label for="">الصلاحيات :</label>
                        <ul>
                            @foreach($user->roles as $role)
                            <li>{{$role->name}}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
