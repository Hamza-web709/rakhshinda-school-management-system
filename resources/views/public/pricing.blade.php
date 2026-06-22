@extends('layouts.public')
@section('title', 'Admission Guidance - Rakhshinda Public Secondary School')
@section('content')
<section class="ss-page-hero">
    <div class="container">
        <span class="ss-kicker">Admission Guidance</span>
        <h1>School fee and admission details are confirmed by the office</h1>
        <p>For class-wise fee information, required documents, and admission availability, please contact the school office.</p>
        <a href="{{ route('admission') }}" class="btn ss-btn-white btn-lg mt-3">Go to Admission</a>
    </div>
</section>
@endsection
