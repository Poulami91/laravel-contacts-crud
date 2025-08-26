@extends('layout')

@section('content')
<h1>Import Contacts from XML</h1>

<form action="{{ route('contacts.import.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="xml_file" required>
    <button type="submit">Import</button>
</form>
@endsection