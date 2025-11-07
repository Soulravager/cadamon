@extends('layouts.app')

@section('content')
    <x-contact.contactmain />
    <x-base.middlesection />
    <x-faq.faqsection :faqs="$faqs" />
@endsection
