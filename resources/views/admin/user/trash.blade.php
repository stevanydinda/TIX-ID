@extends('template.app')

@section('content')
    <div class="container my-3">
        <div class="d-flex justify-content-end">
           <a href = "{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    <h3 class="my-3">Data Sampah User</h3>
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
         @foreach ($userTrash as $key => $user)
               <td>{{ $key+1 }}</td>
                    <td>{{ $user['name'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td>
                        @if ($user['role'] == 'admin')
                            <span class="badge badge-primary">{{ $user['role'] }}</span>
                        @else
                            <span class="badge badge-success">{{ $user['role'] }}</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.users.restore', $user->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger">Kembalikan</button>
                        </form>
                         <form action="{{ route('admin.users.delete_permanent', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Permanent</button>
                        </form>
                    </td>
                </tr>
            @endforeach
    </table>
</div>
@endsection
