@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<h1 class="page-title mb-4">Profile</h1>
<div class="card premium-card"><div class="card-body p-4"><form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="row g-3">@csrf @method('PUT')<div class="col-md-6"><label class="form-label">Name</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control"></div><div class="col-md-6"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div><div class="col-md-6"><label class="form-label">Avatar</label><input type="file" name="avatar" class="form-control"></div><div class="col-12"><button class="btn btn-primary">Save Profile</button></div></form></div></div>
@endsection