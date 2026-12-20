@extends('saas._layout')
@section('title', 'শপটি সাময়িকভাবে বন্ধ')
@section('content')
    <div class="icon">🛠️</div>
    <h1>{{ $tenant->name }} সাময়িকভাবে বন্ধ আছে</h1>
    <p>শপটি এখন অর্ডার নিচ্ছে না। কিছুক্ষণ পরে আবার চেষ্টা করুন।</p>
@endsection
