@extends('layout.app')

@section('content')
    <!-- ===== Main Content Start ===== -->
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">

            <!-- ====== Tabla de Usuarios Google Start -->
            @include('partials.table.table-google-users')
            <!-- ====== Tabla de Usuarios Google End -->

        </div>
    </main>
    <!-- ===== Main Content End ===== -->

    <!-- ===== Modal de Eliminación de Usuario Google ===== -->
    @include('partials.modals.delete-user-google')
@endsection
