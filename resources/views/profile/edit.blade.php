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
    .preview-container {
        position: relative;
        display: inline-block;
    }
    .foto-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #dee2e6;
        object-fit: cover;
        cursor: pointer;
    }
    .foto-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
    }
    .preview-container:hover .foto-overlay {
        display: flex;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- Edit Profile Form -->
        <div class="card profile-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Profile
                </h3>
            </div>
            <div class="card-body profile-info">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="username">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror" 
                                       name="username" value="{{ old('username', $user->username) }}" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="foto">Foto Profile</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('foto') is-invalid @enderror" 
                                   id="foto" name="foto" accept="image/*" onchange="previewImage(event)">
                            <label class="custom-file-label" for="foto">Choose file</label>
                        </div>
                        @error('foto')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB</small>
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Current Profile Picture -->
        <div class="card profile-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-circle mr-2"></i>
                    Preview Foto
                </h3>
            </div>
            <div class="card-body">
                <div class="profile-avatar">
                    <div class="preview-container">
                        @if($user->foto)
                            <img id="foto-preview" 
                                 src="{{ asset('storage/' . $user->foto) }}" 
                                 alt="Profile {{ $user->username }}" 
                                 class="foto-preview"
                                 onclick="document.getElementById('foto').click()"
                                 onerror="this.src='{{ asset('dist/img/user2-160x160.jpg') }}'">
                        @else
                            <img id="foto-preview" 
                                 src="{{ asset('dist/img/user2-160x160.jpg') }}" 
                                 alt="Default Avatar" 
                                 class="foto-preview"
                                 onclick="document.getElementById('foto').click()">
                        @endif
                        <div class="foto-overlay" onclick="document.getElementById('foto').click()">
                            <i class="fas fa-camera fa-2x"></i>
                        </div>
                    </div>
                    <h4 class="mt-2">{{ $user->username }}</h4>
                    <p class="text-muted">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</p>
                    <small class="text-muted">Klik foto untuk mengganti</small>
                </div>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="card profile-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-key mr-2"></i>
                    Ubah Password
                </h3>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="username" value="{{ $user->username }}">
                    <input type="hidden" name="email" value="{{ $user->email }}">
                    
                    <div class="form-group">
                        <label for="current_password">Password Lama</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                               name="current_password">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password" minlength="8">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Minimal 8 karakter</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" name="password_confirmation">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-warning btn-block">
                            <i class="fas fa-key mr-2"></i>
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('foto-preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Form validation for password confirmation
$('form').on('submit', function(e) {
    const password = $(this).find('input[name="password"]').val();
    const confirmation = $(this).find('input[name="password_confirmation"]').val();
    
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