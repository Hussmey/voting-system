@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                  الادوار
                </div>
                <div class="card-body">
                    @session('success')
                        <div class="alert alert-success" role="alert">
                            {{ $value}}
                        </div>
                    @endsession
                    @can('الصلاحيات الكاملة للادوار')
                    <a href="{{route('roles.create')}}" class="btn btn-block btn-primary">Create</a>
                    @endcan
                    <table class="table table-border">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>الدور</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                            <tr>
                                <td>{{ $role->id}}</td>
                                <td> {{ $role->name}}</td>
                                <td>
                                  @can('تعديل دور')
                                    <a href="{{route('roles.edit', $role->id)}}" class="btn btn-block btn-primary">Eite</a>
                                    @endcan

                                    @can('عرض دور')
                                    <a href="{{route('roles.show', $role->id)}}"  class="btn btn-block btn-success">Show</a>
                                    @endcan

                                    @can('حذف دور')
                                    <form action="{{route('roles.destroy', $role->id)}}" method="post">
                                            @csrf
                                            @METHOD('DELETE')
                                        <button type="submit" class="btn btn-block btn-danger"  
                                        onclick="return confirm(' ؟  {{$role->name}} متأكد تريد الحذف')"
                                        >Delete</button>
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