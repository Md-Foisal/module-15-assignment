@extends('layouts.app')

@section('content')
  <section class="py-5">
    <div class="container px-5">
      <div class="bg-light rounded-4 py-5 px-4 px-md-5 text-center">
        @if(Session::has('success_message'))
          <div class="alert alert-success">
            <h2 class="fw-bolder mb-0">{{ Session::get('success_message') }}</h2>
            <p class="lead fw-normal text-muted mb-0">The data you submitted is shown below:</p>
          </div>
        @endif

        @if(Session::has('submitted_data'))
          <div class="mt-4 text-start">
            <p><strong>Name:</strong> {{ Session::get('submitted_data.name') }}</p>
            <p><strong>Email:</strong> {{ Session::get('submitted_data.email') }}</p>
            <p><strong>Phone:</strong> {{ Session::get('submitted_data.phone') }}</p>
            <p><strong>Message:</strong> {{ Session::get('submitted_data.message') }}</p>

            @if(Session::get('submitted_data.file_path'))
              <p><strong>Uploaded File:</strong> <a href="{{ Session::get('submitted_data.file_path') }}" target="_blank">View
                  File</a></p>
            @endif
          </div>
        @endif
      </div>
    </div>
  </section>
@endsection