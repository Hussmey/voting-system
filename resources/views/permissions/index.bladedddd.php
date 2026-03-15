@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                  الصلاحيات
                </div>
                <div class="card-body">
                    @session('success')
                        <div class="alert alert-success" role="alert">
                            {{ $value}}
                        </div>
                    @endsession
                    @can('الصلاحيات الكاملة للصلاحيات')
                    <a href="{{route('permissions.create')}}" class="btn btn-block btn-primary">Create</a>
                    @endcan
                    <table class="table table-border">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>permission</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permissions as $permission)
                            <tr>
                                <td>{{ $permission->id}}</td>
                                <td> {{ $permission->name}}</td>
                                <td>
                                 @can('تعديل صلاحية')
                                    <a href="{{route('permissions.edit', $permission->id)}}" class="btn btn-block btn-primary">Edit</a>
                                  @endcan
                                  @can('عرض صلاحية')
                                    <a href="{{route('permissions.show', $permission->id)}}"  class="btn btn-block btn-success">Show</a>
                                   @endcan
                                   
                                   @can('حذف صلاحية')
                                   <form action="{{route('permissions.destroy', $permission->id)}}" method="post">
                                        @csrf
                                        @METHOD('DELETE')
                                        <button type="submit" class="btn btn-block btn-danger" onclick="return confirm(' ؟  {{$permission->name}} متأكد تريد الحذف')" >Delete</button>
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