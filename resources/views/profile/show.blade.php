@extends('template.master')

@section('css')
<style>
    .profile-card {
        margin-bottom: 20px;
    }
    .profile-info {
        padding: 15px;
    }
    .profile-avatar {
        text-align: center;
        margin-bottom: 20px;
    }
    .profile-avatar img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #dee2e6;
        object-fit: cover;
    }
    .info-row {
        margin-bottom: 15px;
    }
    .info-label {
        font-weight: bold;
        color: #495057;
    }
    .info-value {
        color: #6c757d;
    }
    .btn-container {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }
</style>
@endsection

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-primary">
            {{ session()->get('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <!-- Profile Information Card -->
            <div class="card profile-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-2"></i>
                        Informasi Profile
                    </h3>
                </div>
                <div class="card-body profile-info">
                    <div class="row info-row">
                        <div class="col-md-6">
                            <div class="info-label">Username:</div>
                            <div class="info-value">{{ $user->username }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Email:</div>
                            <div class="info-value">{{ $user->email }}</div>
                        </div>
                    </div>
                    
                    <div class="row info-row">
                        <div class="col-md-6">
                            <div class="info-label">Role:</div>
                            <div class="info-value">
                                <span class="badge badge-info">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Bergabung Sejak:</div>
                            <div class="info-value">{{ $user->created_at->format('d F Y') }}</div>
                        </div>
                    </div>

                    @if($user->guru)
                    <div class="row info-row">
                        <div class="col-12">
                            <div class="info-label">Data Guru:</div>
                            <div class="info-value">{{ $user->guru->nama ?? 'Data guru tidak ditemukan' }}</div>
                        </div>
                    </div>
                    @endif

                    @if($user->isWaliSantri() && $user->waliSantri)
                    <div class="row info-row">
                        <div class="col-12">
                            <div class="info-label">Data Wali Santri:</div>
                            <div class="info-value">{{ $user->waliSantri->nama ?? 'Data wali santri tidak ditemukan' }}</div>
                        </div>
                    </div>
                    @endif

                    <div class="btn-container">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Profile
                        </a>
                        <button type="button" class="btn btn-warning" onclick="showChangePasswordModal()">
                            <i class="fas fa-key mr-2"></i>
                            Ubah Password
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Profile Picture Card -->
            <div class="card profile-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-circle mr-2"></i>
                        Foto Profile
                    </h3>
                </div>
                <div class="card-body">
                    <div class="profile-avatar">
                        <img src="{{ Storage::url($user->foto) }}" 
                             alt="Profile {{ $user->username }}" 
                             class="img-circle elevation-2">
                        <h4 class="mt-2">{{ $user->username }}</h4>
                        <p class="text-muted">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</p>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="info-label">Hari Bergabung</div>
                            <div class="info-value"><strong>{{ $user->created_at->diffInDays() }}</strong></div>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Terakhir Update</div>
                            <div class="info-value"><strong>{{ $user->updated_at->format('d/m/Y') }}</strong></div>
                        </div>
                    </div>

                    @if($user->hasFoto())
                    <div class="text-center mt-3">
                        <form action="{{ route('profile.delete-foto') }}" method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash mr-1"></i>
                                Hapus Foto
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h4 class="modal-title">
                            <i class="fas fa-key mr-2"></i>
                            Ubah Password
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        
                        <div class="form-group">
                            <label for="current_password">Password Lama <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password Baru <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" minlength="8" required>
                            <small class="form-text text-muted">Minimal 8 karakter</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
function showChangePasswordModal() {
    $('#changePasswordModal').modal('show');
}

// Form validation for password confirmation
$('form').on('submit', function(e) {
    const password = $('input[name="password"]').val();
    const confirmation = $('input[name="password_confirmation"]').val();
    
    if (password && password !== confirmation) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Password Tidak Cocok',
            text: 'Konfirmasi password tidak sesuai dengan password baru.',
        });
    }
});
</script>
@endsection