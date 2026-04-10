@extends('layouts.app')
@section('content')
@if(session('success'))
    <div  style="color: green;">
        {{ session('success') }}
    </div>
@endif
<form action="{{ route('users.index') }}" method="POST">
    @csrf
    <input style="border: {{ $errors->has('name') ? '1px solid red' : '1px solid black' }}" type="text" name="name" placeholder="Name...">
    <input style="border: {{ $errors->has('email') ? '1px solid red' : '1px solid black' }}" type="email" name="email" placeholder="Email...">
    <textarea style="border: {{ $errors->has('message') ? '1px solid red' : '1px solid black' }}" type="message" name="message"  placeholder="Message..."></textarea>
    {{-- @error('message') --}}
        <div style="color: red;">{{ $errors->first('message') }}</div>
    {{-- @enderror --}}
    <button type="submit">Submit</button>
</form>
@endsection
 