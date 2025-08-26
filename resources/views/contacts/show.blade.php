@extends('layout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Contact Details</h2>
                <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Back</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $contact->name }}</h5>
                    <p class="card-text"><strong>Email:</strong> {{ $contact->email }}</p>
                    <p class="card-text"><strong>Phone:</strong> {{ $contact->phone }}</p>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this contact?')">Delete</button>
                </form>
            </div>

        </div>
    </div>
@endsection
