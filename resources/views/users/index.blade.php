<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <table class="table table-bordered" id="users-table">
                    <thead>
                        <tr>
                            <th>Name</th><th>Email</th><th>Mobile</th>
                            <th>DOB</th><th>Gender</th><th>Status</th>
                            <th>Blogs Count</th><th>Action</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>
    </div>

    @push('scripts')
<script>
$(function () {
    $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('users.index') }}",
            type: 'GET'
        },
        columns: [
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'mobile', name: 'mobile'},
            {data: 'dob', name: 'dob'},
            {data: 'gender', name: 'gender'},
            {data: 'status', name: 'status'},
            {data: 'blogs_count', name: 'blogs_count'},
            {data: 'action', orderable: false, searchable: false}
        ]
    });
});
</script>

    @endpush
</x-app-layout>
