@extends('layouts.app')

@section('title', 'Lapangan Olahraga - RuangGerak')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">

        <h2 class="fw-bold text-forest">
            Lapangan Olahraga
        </h2>

        <p class="text-muted">
            Eksplor berbagai fasilitas olahraga
            di Sentul dan Pakansari, Bogor.
        </p>

    </div>

    @include('partials.etalase-lapangan')

</div>

@endsection