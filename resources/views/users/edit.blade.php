@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit User</h2>
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf @method('PUT')
        <input type="text" name="name" value="{{ $user->name }}" class="form-control mb-2">
        <input type="text" name="mobile" value="{{ $user->mobile }}" class="form-control mb-2">
        <select name="status" class="form-control mb-2">
            <option value="Active" {{ $user->status=='Active'?'selected':'' }}>Active</option>
            <option value="Inactive" {{ $user->status=='Inactive'?'selected':'' }}>Inactive</option>
        </select>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
