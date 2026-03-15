@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">
                        تعديل الدور
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="">اسم الدور :</label> {{$role->name}}
                    </div>

                    <div class="form-group">
                        <label for="">الصلاحيات :</label>
                        <ul>
                            @foreach($role->permissions as $permission)
                            <li>{{$permission->name}}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
