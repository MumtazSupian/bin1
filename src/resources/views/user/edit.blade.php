@extends('layouts.app')

@section('content')

<div class="card p-4">
    <h4>Edit User</h4>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill me-1"></i>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('user.update',$user->id) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" value="{{ $user->email }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label>Nama</label>
                <input type="text" name="name" value="{{ $user->name }}" class="form-control">
            </div>

            <div class="col-md-6 mt-3">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                    <option value="employee" {{ $user->role=='employee'?'selected':'' }}>Employee</option>
                </select>
            </div>

            <div class="col-md-6 mt-3">
                <label>Password (opsional)</label>
                <input type="password" name="password" class="form-control">
            </div>
        </div>

        <button class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>

@endsection