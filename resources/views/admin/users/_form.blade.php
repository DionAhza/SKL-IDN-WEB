<div class="space-y-5">
    <div>
        <label class="form-label">Nama Lengkap *</label>
        <input type="text" name="name" class="form-input" value="{{ old('name',$user->name??'') }}" required>
    </div>
    <div>
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-input" value="{{ old('email',$user->email??'') }}" required>
    </div>
    <div>
        <label class="form-label">Password {{ isset($user)?'(kosongkan jika tidak diubah)':'' }} *</label>
        <input type="password" name="password" class="form-input" autocomplete="new-password" {{ isset($user)?'':' required' }}>
    </div>
    <div>
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-input" autocomplete="new-password">
    </div>
    <div>
        <label class="form-label">Role *</label>
        <select name="role" class="form-input" required id="role-select" onchange="toggleMajorClass()">
            <option value="">-- Pilih Role --</option>
            @foreach(['admin','guru','siswa'] as $r)
                <option value="{{ $r }}" {{ old('role',$user->role??'')===$r?'selected':'' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
    </div>
    <div id="major-class-fields" class="{{ old('role',$user->role??'')!=='siswa'?'hidden':'' }} space-y-5">
        <div>
            <label class="form-label">Jurusan</label>
            <select name="major" class="form-input">
                <option value="">-- Pilih Jurusan --</option>
                @foreach(['RPL','TKJ','DKV'] as $m)
                    <option value="{{ $m }}" {{ old('major',$user->major??'')===$m?'selected':'' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Kelas</label>
            <input type="text" name="class" class="form-input" value="{{ old('class',$user->class??'') }}" placeholder="Contoh: XII RPL 1">
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleMajorClass(){
    const role = document.getElementById('role-select').value;
    document.getElementById('major-class-fields').classList.toggle('hidden', role !== 'siswa');
}
</script>
@endpush
