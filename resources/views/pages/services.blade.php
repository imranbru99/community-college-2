@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Commonside2 offers Open Enrollment Intake, Transfer-Ready Tracks, Community Workshop Labs, Academic Path Desk, Community Registrar, and Community Continuing Ed pathways across Portland, Beaverton, Hillsboro, Gresham & Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['open-enrollment-intake','Open Enrollment Intake','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['transfer-ready-tracks','Transfer-Ready Tracks','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['community-workshop-labs','Community Workshop Labs','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['academic-path-desk','Academic Path Desk','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['community-registrar','Community Registrar','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['community-continuing-ed','Community Continuing Ed','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
