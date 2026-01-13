<x-default-layout>

    @section('title', 'Submitted Forms')

    @section('breadcrumbs')
        {{ Breadcrumbs::render('home') }}
        <!-- You might need to add a breadcrumb definition for 'forms.index' if you want it specific -->
    @endsection

    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <div class="d-flex align-items-center position-relative my-1">
                    {!! getIcon('magnifier', 'fs-3 position-absolute ms-5') !!}
                    <input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid w-250px ps-13" placeholder="Search Form" />
                </div>
            </div>
        </div>

        <div class="card-body py-4">
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_forms">
                <thead>
                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                        <th class="min-w-125px">Full Name</th>
                        <th class="min-w-125px">Email</th>
                        <th class="min-w-125px">Phone</th>
                        <th class="min-w-125px">Subject</th>
                        <th class="min-w-125px">Message</th>
                        <th class="min-w-125px">Date</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#kt_table_forms').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('forms.index') }}",
                columns: [
                    {data: 'full_name', name: 'full_name'},
                    {data: 'email', name: 'email'},
                    {data: 'phone', name: 'phone'},
                    {data: 'subject', name: 'subject'},
                    {data: 'message', name: 'message'},
                    {data: 'created_at', name: 'created_at'},
                ]
            });

             // Search
            $('[data-kt-user-table-filter="search"]').on('keyup', function () {
                table.search(this.value).draw();
            });
        });
    </script>
    @endpush
</x-default-layout>
