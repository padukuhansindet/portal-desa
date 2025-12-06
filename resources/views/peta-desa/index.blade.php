@extends('layouts.main')

@section('content')
<section class="counts section-bg">
    <div class="container">

        {{-- PETA DUKUH --}}
        <div class="section-title">
            <h2>Peta Dukuh</h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto p-3">
                <iframe width="100%" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                    id="gmap_canvas"
                    src="https://maps.google.com/maps?width=520&amp;height=400&amp;hl=en&amp;q={{ urlencode($petaDesa->alamat) }}&amp;t=h&amp;z=13&amp;ie=UTF8&amp;iwloc=B&amp;output=embed">
                </iframe>
            </div>
        </div>

        {{-- PETA AKTIVITAS MASYARAKAT --}}
        <div class="section-title mt-5">
            <h2>Peta Aktivitas Masyarakat Perbangunan</h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto p-3">
                <img src="{{ asset('storage/img-aktivitas/aktivitas.jpeg') }}"
                     alt="Peta Aktivitas Masyarakat"
                     class="img-fluid">
            </div>
        </div>

	{{-- PETA TITIK TIMBULAN SAMPAH --}}
        <div class="section-title mt-5">
            <h2>Peta Titik Timbulan Sampah</h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto p-3">
                <img src="{{ asset('storage/img-timbulan/a.jpeg') }}"
                     alt="Peta Timbulan a"
                     class="img-fluid">
		<img src="{{ asset('storage/img-timbulan/b.jpeg') }}"
                     alt="Peta Timbulan b"
                     class="img-fluid">
		<img src="{{ asset('storage/img-timbulan/c.jpeg') }}"
                     alt="Peta Timbulan c"
                     class="img-fluid">
            </div>
        </div>

 	{{-- PETA TITIK REKOMENDASI PENAMBAHAN BANK SAMPAH --}}
        <div class="section-title mt-5">
            <h2>Peta Titik Rekomendasi Penambahan Bank Sampah</h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto p-3">
                <img src="{{ asset('storage/img-rekomendasi/rekomendasi.jpeg') }}"
                     alt="Peta Rekomendasi Penambahan"
                     class="img-fluid">
            </div>
        </div>

	{{-- PETA RUTE PENGANGKUTAN SAMPAH EFEKTIF --}}
        <div class="section-title mt-5">
            <h2>Peta Rute Pengangkutan Sampah Efektif</h2>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto p-3">
                <img src="{{ asset('storage/img-rute/rute.jpeg') }}"
                     alt="Peta Rute Efektif"
                     class="img-fluid">
            </div>
        </div>



    </div>
</section>
@endsection