@extends('layouts.app')

@section('content')
<x-home.hero />
<x-home.browse />
<x-home.auctionsection />
@include('components.home.wholesale')
@include('components.home.retail')
@include('components.home.map')


@endsection


