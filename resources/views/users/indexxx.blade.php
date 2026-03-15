@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                  المستخدمين
                </div>
                <div class="card-body">
                    @session('success')
                        <div class="alert alert-success" role="alert">
                            {{ $value}}
                        </div>
                    @endsession
                    @can('الصلاحيات الكاملة للمستخدم')
                    <a href="{{route('users.create')}}" class="btn btn-block btn-primary">انشاء مستخدم جديد</a>
                    @endcan
                    <table class="table table-border">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>اسم المستخدم</th>
                                <th>البريد الاكتروني</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id}}</td>
                                <td> {{ $user->name}}</td>
                                <td> {{ $user->email}}</td>
                                <td>
                                @can('تعديل مستخدم')
                                    <a href="{{route('users.edit', $user->id)}}" class="btn btn-block btn-primary">تعديل</a>
                                    @endcan
                                    @can('عرض مستخدم')
                                    <a href="{{route('users.show', $user->id)}}"  class="btn btn-block btn-success">اضهار</a>
                                    @endcan
                                    @can('حذف مستخدم')
                                    <form action="{{route('users.destroy', $user->id)}}" method="post">
                                            @csrf
                                            @METHOD('DELETE')
                                        <button type="submit" class="btn btn-block btn-danger"  
                                        onclick="return confirm(' ؟  {{$user->name}} متأكد تريد الحذف')"
                                        >مسح</button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection