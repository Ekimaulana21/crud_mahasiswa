@foreach ([
    'nim'     => ['NIM', 'text'],
    'nama'    => ['Nama', 'text'],
    'email'   => ['Email', 'email'],
    'jurusan' => ['Jurusan', 'text'],
] as $field => [$label, $type])
    <div class="mb-3">
        <label for="{{ $field }}" class="form-label">{{ $label }}</label>
        <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}"
               class="form-control @error($field) is-invalid @enderror"
               value="{{ old($field, isset($mahasiswa) ? $mahasiswa->$field : '') }}">
        @error($field)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<button type="submit" class="btn btn-success">Simpan</button>
<a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>