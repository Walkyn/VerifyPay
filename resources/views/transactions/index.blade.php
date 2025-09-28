@extends('layout.app')

@section('content')
    <!-- ===== Main Content Start ===== -->
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">

            <!-- ====== Table One Start -->
            @include('partials.table.table-01')
            <!-- ====== Table One End -->

        </div>
    </main>
    <!-- ===== Main Content End ===== -->
@endsection
