@extends('layout.app')

@section('content')

    <!-- ===== Main Content Start ===== -->
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <div class="grid grid-cols-12 gap-4 md:gap-6">

                <div class="col-span-12">
                    <!-- ====== Table One Start -->
                    @include('partials.table.table-users')
                    <!-- ====== Table One End -->
                </div>
            </div>
        </div>
    </main>
    <!-- ===== Main Content End ===== -->

    <!-- ===== Modales de Usuarios ===== -->
    @include('partials.modals.view-user')
    @include('partials.modals.delete-user')
    @include('partials.modals.notification-modal')
@endsection
