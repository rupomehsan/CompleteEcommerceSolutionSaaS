@extends('saas._layout')
@section('title', 'শপ পাওয়া যায়নি')
@section('content')
    <div class="icon">🔍</div>
    <h1>এই ঠিকানায় কোনো শপ নেই</h1>
    <p><code>{{ $host }}</code> ঠিকানাটি কোনো শপের সাথে যুক্ত নয়।</p>
@endsection
