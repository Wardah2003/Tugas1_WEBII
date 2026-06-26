<x-appadmin-layout>
    <div class="container mt-4">

        {{-- Flash message --}}
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Manajemen Customer</h1>
            <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
                + Tambah Customer
            </a>
        </div>

        {{-- Tabel --}}
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $i => $customer)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->alamat }}</td>
                            <td>
                                <a href="{{ route('admin.customers.edit', $customer->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    ✏️ Edit
                                </a>
                                <form method="POST" action="{{ route('admin.customers.destroy', $customer->id) }}"
                                    onsubmit="return confirm('Yakin hapus customer ini?')" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data customer.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-appadmin-layout>