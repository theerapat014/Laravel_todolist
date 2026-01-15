@extends('template.default')

@section('title', 'Workshop FORM')

@section('content')
    {{-- ใช้ tag <a> แทน button และใส่ url ไปที่ /todo --}}
    <a href="{{ url('/todo') }}" class="btn btn-primary">Primary</a>
@endsection
