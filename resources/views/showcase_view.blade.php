@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">My Showcase</h2>
        <a href="/showcase" class="btn btn-primary">Edit Showcase</a>
    </div>

    @php($s1 = $data['step1'] ?? [])
    @php($s2 = $data['step2'] ?? [])
    @php($s3 = $data['step3'] ?? [])
    @php($s4 = $data['step4'] ?? [])

    <div class="card mb-4">
        <div class="card-header">General Information</div>
        <div class="card-body">
            <div class="row mb-2"><div class="col-sm-4 text-muted">Contact</div><div class="col-sm-8">{{ $s1['contact_name'] ?? '-' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Company</div><div class="col-sm-8">{{ $s1['company'] ?? '-' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Phone</div><div class="col-sm-8">{{ $s1['phone'] ?? '-' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Email</div><div class="col-sm-8">{{ $s1['email'] ?? '-' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Address</div><div class="col-sm-8">{{ $s1['address1'] ?? '' }} {{ $s1['address2'] ?? '' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">City/State</div><div class="col-sm-8">{{ $s1['city'] ?? '' }} {{ $s1['state'] ?? '' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Zip/Country</div><div class="col-sm-8">{{ $s1['zip'] ?? '' }} {{ $s1['country'] ?? '' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Main/Sub Category</div><div class="col-sm-8">{{ $s1['main_category'] ?? '-' }} / {{ $s1['sub_category'] ?? '-' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Description</div><div class="col-sm-8">{{ $s1['description'] ?? '-' }}</div></div>
            <div class="row"><div class="col-sm-4 text-muted">Overview</div><div class="col-sm-8">{{ $s1['overview'] ?? '-' }}</div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Links</div>
        <div class="card-body">
            <div class="row mb-2"><div class="col-sm-4 text-muted">Homepage</div><div class="col-sm-8">{{ $s2['homepage'] ?? '-' }}</div></div>
            <div class="row mb-2"><div class="col-sm-4 text-muted">Reservation</div><div class="col-sm-8">{{ $s2['reservation'] ?? '-' }}</div></div>
            <div class="row"><div class="col-sm-4 text-muted">Video</div><div class="col-sm-8">{{ $s2['video'] ?? '-' }}</div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Assets</div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-sm-4 text-muted">Logo</div>
                <div class="col-sm-8">
                    @if (!empty($s3['logo']))
                        <img src="{{ $s3['logo'] }}" alt="Logo" style="max-height:80px">
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-4 text-muted">Gallery</div>
                <div class="col-sm-8 d-flex flex-wrap gap-2">
                    @if (!empty($s3['gallery']))
                        @foreach ($s3['gallery'] as $g)
                            <img src="{{ $g }}" alt="Gallery" style="height:70px;border-radius:6px">
                        @endforeach
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4 text-muted">Brochure</div>
                <div class="col-sm-8">
                    @if (!empty($s3['brochure']))
                        <a href="{{ $s3['brochure'] }}" target="_blank">Download brochure</a>
                    @else
                        -
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">FAQ</div>
        <div class="card-body">
            @if (!empty($s4))
                <div class="accordion" id="faqAccordion">
                    @foreach ($s4 as $idx => $item)
                        @if (!empty($item['q']) || !empty($item['a']))
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="h{{ $idx }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c{{ $idx }}">
                                    {{ $item['q'] ?? 'Vraag' }}
                                </button>
                            </h2>
                            <div id="c{{ $idx }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">{{ $item['a'] ?? '' }}</div>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="text-muted">Geen FAQ items.</div>
            @endif
        </div>
    </div>
</div>
@endsection


