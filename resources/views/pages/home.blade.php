@extends('layouts.main')

@section('title', 'Home')

@section('content')

<x-ui.hero />
<x-ui.element.img-txt />
<x-ui.cta />
<x-ui.sponsor />

{{-- Footer --}}

@endsection
