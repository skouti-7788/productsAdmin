@extends('layouts.app')
@section('content')
@if(session('success'))
    <div  style="color: green;">
        {{ session('success') }}
    </div>
@endif
<form action="{{ route('users.inscription') }}" method="POST">
    @csrf
    name :
    <input style="border: {{ $errors->has('name') ? '1px solid red' : '1px solid black' }}" type="text" name="name" placeholder="Name...">
    {{-- <p style="color: {{ $errors->has('name') ? 'red' : 'black' }}">{{ $errors->first('name') }}</p> --}}
    @error('name')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    email :
    <input style="border: {{ $errors->has('email') ? '1px solid red' : '1px solid black' }}" type="email" name="email" placeholder="Email...">
    {{-- <p style="color: {{ $errors->has('email') ? 'red' : 'black' }}">{{ $errors->first('email') }}</p> --}}
    @error('email')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    age :
    <input style="border: {{ $errors->has('age') ? '1px solid red' : '1px solid black' }}" type="number" name="age"  placeholder="Age...">
    {{-- <p style="color: {{ $errors->has('age') ? 'red' : 'black' }}">{{ $errors->first('age') }}</p> --}}
    @error('age')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    telehpone
    <input style="border: {{ $errors->has('telehpone') ? '1px solid red' : '1px solid black' }}" type="tel" name="telehpone"  placeholder="Telephone...">
    {{-- <p style="color: {{ $errors->has('telehpone') ? 'red' : 'black' }}">{{ $errors->first('telehpone') }}</p> --}}
    @error('telehpone')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    password :
    <input style="border: {{ $errors->has('password') ? '1px solid red' : '1px solid black' }}" type="password" name="password"  placeholder="password...">
    {{-- <p style="color: {{ $errors->has('password') ? 'red' : 'black' }}">{{ $errors->first('password') }}</p> --}}
    @error('password')
        <div style="color: red;">{{ $message }}</div>
    @enderror
    confirmation password :
    <input style="border: {{ $errors->has('password_confirmation') ? '1px solid red' : '1px solid black' }}" type="password_confirmation" name="password_confirmation"  placeholder="password confirmation...">
    {{-- <p style="color: {{ $errors->has('password_confirmation') ? 'red' : 'black' }}">{{ $errors->first('password_confirmation') }}</p> --}}
    @error('password_confirmation')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    {{-- @error('message') --}}
        {{-- <div style="color: red;">{{ $errors->first('message') }}</div> --}}
    {{-- @enderror --}}
    <button type="submit">Submit</button>
</form>
@endsection