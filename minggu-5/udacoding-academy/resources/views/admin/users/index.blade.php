<x-layout title="Manajemen User">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Panel Admin</span>
        <h1>Manajemen User &amp; Role</h1>
        <p class="muted">Ubah role akun (admin, mentor, peserta) atau nonaktifkan/aktifkan akun pengguna.</p>
      </div>
      <a href="{{ route('admin.dashboard') }}" class="btn btn-soft">Kembali ke Dashboard</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <div class="actions">
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm {{ $roleFilter === '' ? 'btn-active' : 'btn-soft' }}">Semua</a>
        @foreach (['admin' => 'Admin', 'mentor' => 'Mentor', 'peserta' => 'Peserta'] as $kode => $label)
          <a href="{{ route('admin.users.index', ['role' => $kode]) }}" class="btn btn-sm {{ $roleFilter === $kode ? 'btn-active' : 'btn-soft' }}">
            {{ $label }}
          </a>
        @endforeach
      </div>

      <section class="card table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status Akun</th>
              <th>Ubah Role</th>
              <th>Aksi Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $u)
              <tr>
                <td class="text-left"><strong>{{ $u->name }}</strong></td>
                <td>{{ $u->email }}</td>
                <td><span class="badge">{{ strtoupper($u->role) }}</span></td>
                <td>
                  @if ($u->is_active)
                    <span class="badge badge-teal">Aktif</span>
                  @else
                    <span class="badge badge-draft">Nonaktif</span>
                  @endif
                </td>
                <td>
                  @if ($u->id === auth()->id())
                    <span class="muted">Akun sendiri</span>
                  @else
                    <form method="POST" action="{{ route('admin.users.role', $u) }}" class="role-form">
                      @csrf
                      @method('PATCH')
                      <div class="field">
                        <select name="role" aria-label="Pilih role {{ $u->name }}">
                          @foreach (['admin', 'mentor', 'peserta'] as $r)
                            <option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                          @endforeach
                        </select>
                      </div>
                      <button type="submit" class="btn btn-sm">Simpan</button>
                    </form>
                  @endif
                </td>
                <td>
                  @if ($u->id === auth()->id())
                    <span class="muted">-</span>
                  @else
                    <form
                      method="POST"
                      action="{{ route('admin.users.status', $u) }}"
                      class="inline-form"
                      onsubmit="return confirm('Yakin ingin {{ $u->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $u->name }}?');"
                    >
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-danger' : 'btn-teal' }}">
                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6">Belum ada pengguna.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </section>

      @include('partials.pagination', ['paginator' => $users])
    </div>
  </section>
</x-layout>
